import { useHttp, usePage } from '@inertiajs/react';
import { IconMovie, IconPlayerPlay } from '@tabler/icons-react';
import type { DragEvent, ReactNode } from 'react';
import { useEffect, useRef, useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Empty, EmptyDescription, EmptyHeader } from '@/components/ui/empty';
import { Progress } from '@/components/ui/progress';
import { Skeleton } from '@/components/ui/skeleton';
import { useTranslation } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import media from '@/routes/admin/media';
import type { CmsEditorProps, CmsMediaItem } from '@/types';

export type MediaKind = 'image' | 'video';

type UploadResponse = { data: CmsMediaItem };

const MIME_TYPES: Record<string, string[]> = {
    jpg: ['image/jpeg'],
    png: ['image/png'],
    webp: ['image/webp'],
    mp4: ['video/mp4'],
};

/**
 * Upload (button or drag and drop) and library picking for one media input.
 * Files are checked in the browser against the server's limits first, then
 * validated again on the server.
 */
export function useMediaPicker(
    kind: MediaKind | 'any',
    onPicked: (item: CmsMediaItem) => void,
) {
    const { t } = useTranslation();
    const limits = (
        usePage().props as unknown as Pick<CmsEditorProps, 'uploadLimits'>
    ).uploadLimits;
    const kinds: MediaKind[] = kind === 'any' ? ['image', 'video'] : [kind];
    const fileInput = useRef<HTMLInputElement>(null);
    const [libraryOpen, setLibraryOpen] = useState(false);
    const [dragging, setDragging] = useState(false);
    const [clientError, setClientError] = useState<string | null>(null);
    const http = useHttp<
        { type: MediaKind; file: File | null },
        UploadResponse
    >({ type: kinds[0], file: null });

    const acceptFor = (fileKind: MediaKind) =>
        limits[fileKind].types.flatMap((type) => MIME_TYPES[type] ?? []);
    const accept = kinds.flatMap(acceptFor);
    const textFor = (fileKind: MediaKind) => ({
        types: limits[fileKind].types
            .map((type) => type.toUpperCase())
            .join(', '),
        max: limits[fileKind].maxMb,
    });
    const limitText = textFor(kinds[0]);

    async function upload(file: File) {
        setClientError(null);
        http.clearErrors();

        const fileKind = kinds.find((candidate) =>
            acceptFor(candidate).includes(file.type),
        );

        if (fileKind === undefined) {
            setClientError(
                t('admin.media.errors.wrong_type', {
                    ...limitText,
                    types: kinds
                        .map((candidate) => textFor(candidate).types)
                        .join(', '),
                }),
            );

            return;
        }

        if (file.size > limits[fileKind].maxMb * 1024 * 1024) {
            setClientError(
                t('admin.media.errors.too_large', textFor(fileKind)),
            );

            return;
        }

        http.transform(() => ({ type: fileKind, file }));

        try {
            const response = await http.post(media.store.url());
            onPicked(response.data);
        } catch {
            if (!http.hasErrors) {
                setClientError(t('admin.media.errors.network'));
            }
        }
    }

    async function uploadAll(files: File[]) {
        for (const file of files) {
            await upload(file);
        }
    }

    const dropzoneProps = {
        'data-dragging': dragging,
        onDragOver: (event: DragEvent) => {
            event.preventDefault();
            setDragging(true);
        },
        onDragLeave: () => setDragging(false),
        onDrop: (event: DragEvent) => {
            event.preventDefault();
            setDragging(false);
            void uploadAll(
                kind === 'any'
                    ? Array.from(event.dataTransfer.files)
                    : Array.from(event.dataTransfer.files).slice(0, 1),
            );
        },
    };

    const fileInputElement = (
        <input
            ref={fileInput}
            type="file"
            accept={accept.join(',')}
            multiple={kind === 'any'}
            className="sr-only"
            tabIndex={-1}
            onChange={(event) => {
                const files = Array.from(event.target.files ?? []);
                event.target.value = '';
                void uploadAll(files);
            }}
        />
    );

    const libraryDialog =
        kind === 'any' ? null : (
            <MediaLibraryDialog
                kind={kind}
                open={libraryOpen}
                onOpenChange={setLibraryOpen}
                onSelect={(item) => {
                    setLibraryOpen(false);
                    onPicked(item);
                }}
            />
        );

    return {
        chooseFile: () => fileInput.current?.click(),
        openLibrary: () => setLibraryOpen(true),
        uploading: http.processing,
        progress: http.progress?.percentage ?? 0,
        error: clientError ?? http.errors.file,
        dragging,
        dropzoneProps,
        /** Render once inside the input: the hidden file input and the library dialog. */
        elements: (
            <>
                {fileInputElement}
                {libraryDialog}
            </>
        ),
        limitText,
    };
}

/**
 * The preview area of a media input: accepts dropped files and shows upload
 * progress over the preview.
 */
export function MediaDropzone({
    picker,
    className,
    children,
}: {
    picker: ReturnType<typeof useMediaPicker>;
    className?: string;
    children: ReactNode;
}) {
    const { t } = useTranslation();

    return (
        <div
            {...picker.dropzoneProps}
            className={cn(
                'relative flex aspect-video w-full shrink-0 items-center justify-center overflow-hidden rounded-lg border border-dashed bg-muted transition-colors data-[dragging=true]:border-primary data-[dragging=true]:bg-primary/5',
                className,
            )}
        >
            {children}
            {picker.uploading && (
                <div className="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-background/80 p-4 text-xs">
                    <Progress value={picker.progress} className="w-3/4" />
                    {t('admin.media.uploading', { percent: picker.progress })}
                </div>
            )}
        </div>
    );
}

type LibraryPage = { data: CmsMediaItem[]; links: { next: string | null } };

/**
 * The media library as a grid, newest first, with "load more".
 */
function MediaLibraryDialog({
    kind,
    open,
    onOpenChange,
    onSelect,
}: {
    kind: MediaKind;
    open: boolean;
    onOpenChange: (open: boolean) => void;
    onSelect: (item: CmsMediaItem) => void;
}) {
    const { t } = useTranslation();
    const http = useHttp<Record<string, never>, LibraryPage>({});
    const [items, setItems] = useState<CmsMediaItem[] | null>(null);
    const [next, setNext] = useState<string | null>(null);

    async function load(url: string, append: boolean) {
        try {
            const page = await http.get(url);
            setItems((current) =>
                append ? [...(current ?? []), ...page.data] : page.data,
            );
            setNext(page.links.next);
        } catch {
            setItems((current) => current ?? []);
        }
    }

    useEffect(() => {
        if (open) {
            void load(media.library.url({ query: { kind } }), false);
        }
        // Reload each time the dialog opens so new uploads show up.
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [open, kind]);

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="sm:max-w-3xl">
                <DialogHeader>
                    <DialogTitle>
                        {kind === 'image'
                            ? t('admin.media.library_images')
                            : t('admin.media.library_videos')}
                    </DialogTitle>
                    <DialogDescription>
                        {t('admin.media.library_title')}
                    </DialogDescription>
                </DialogHeader>
                <div className="max-h-[60vh] overflow-y-auto">
                    {items === null ? (
                        <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            {Array.from({ length: 8 }, (_, index) => (
                                <Skeleton
                                    key={index}
                                    className="aspect-video"
                                />
                            ))}
                        </div>
                    ) : items.length === 0 ? (
                        <Empty>
                            <EmptyHeader>
                                <EmptyDescription>
                                    {t('admin.media.library_empty')}
                                </EmptyDescription>
                            </EmptyHeader>
                        </Empty>
                    ) : (
                        <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            {items.map((item) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    onClick={() => onSelect(item)}
                                    className="group flex flex-col gap-1 rounded-lg text-left outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
                                >
                                    <div className="flex aspect-video items-center justify-center overflow-hidden rounded-lg border bg-muted group-hover:border-primary">
                                        {item.type === 'image' ? (
                                            <img
                                                src={item.url}
                                                alt=""
                                                loading="lazy"
                                                className="size-full object-cover"
                                            />
                                        ) : item.type === 'video' ? (
                                            <video
                                                src={item.url}
                                                preload="metadata"
                                                muted
                                                className="size-full object-cover"
                                            />
                                        ) : (
                                            <IconPlayerPlay className="text-muted-foreground" />
                                        )}
                                    </div>
                                    <span className="flex items-center gap-1 truncate text-xs text-muted-foreground">
                                        {item.type === 'embed' && (
                                            <IconMovie className="size-3.5 shrink-0" />
                                        )}
                                        <span className="truncate">
                                            {item.name}
                                        </span>
                                    </span>
                                </button>
                            ))}
                        </div>
                    )}
                </div>
                {next && (
                    <Button
                        variant="outline"
                        disabled={http.processing}
                        onClick={() => void load(next, true)}
                    >
                        {http.processing
                            ? t('admin.media.loading')
                            : t('admin.media.load_more')}
                    </Button>
                )}
            </DialogContent>
        </Dialog>
    );
}
