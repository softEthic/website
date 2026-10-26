import {
    InfiniteScroll,
    Link,
    router,
    useHttp,
    usePage,
} from '@inertiajs/react';
import {
    IconBrandYoutube,
    IconCopy,
    IconPhoto,
    IconPlayerPlay,
    IconTrash,
    IconUpload,
} from '@tabler/icons-react';
import { useState } from 'react';
import { LanguageTabs } from '@/components/app/cms/language-tabs';
import { useMediaPicker } from '@/components/app/cms/media-picker';
import { UrlPopoverButton } from '@/components/app/cms/url-popover-button';
import { Alert, AlertDescription } from '@/components/ui/alert';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Empty,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
} from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import { Progress } from '@/components/ui/progress';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import media from '@/routes/admin/media';
import type { CmsMediaItem, CmsTranslatedValue } from '@/types';

export type MediaUsagePlace = {
    document: string;
    label: string;
    path: string;
    published: boolean;
};

export type MediaLibraryItem = CmsMediaItem & {
    alt: CmsTranslatedValue;
    usages: MediaUsagePlace[];
};

type MediaFilter = 'all' | 'image' | 'video' | 'embed';

const FILTERS: MediaFilter[] = ['all', 'image', 'video', 'embed'];

function reloadMedia() {
    router.reload({ only: ['media'], reset: ['media'] });
}

/**
 * The Media tab of /admin/content (ADM-MEDIA-01): every upload and video
 * link, filter by type, upload by dropping files anywhere in the section,
 * edit alt text, see where an item is used, and delete unused items.
 */
export function MediaSection({
    items,
    filter,
}: {
    items: MediaLibraryItem[];
    filter: MediaFilter;
}) {
    const { t } = useTranslation();
    const errors = usePage().props.errors as Record<string, string>;
    const [selected, setSelected] = useState<MediaLibraryItem | null>(null);
    const picker = useMediaPicker('any', reloadMedia);
    const embedHttp = useHttp<{ url: string }, { data: CmsMediaItem }>({
        url: '',
    });

    async function addLink(link: string): Promise<string | null> {
        embedHttp.transform(() => ({ url: link }));

        try {
            await embedHttp.post(media.embeds.store.url());
            reloadMedia();

            return null;
        } catch {
            return embedHttp.errors.url ?? t('admin.media.errors.network');
        }
    }

    return (
        <Card
            {...picker.dropzoneProps}
            className="data-[dragging=true]:ring-2 data-[dragging=true]:ring-primary"
        >
            <CardHeader>
                <CardTitle>{t('admin.content.tabs_media')}</CardTitle>
                <CardDescription>
                    {t('admin.content.media_description')}
                </CardDescription>
                <CardAction className="flex flex-wrap gap-2">
                    <Button
                        disabled={picker.uploading}
                        onClick={picker.chooseFile}
                    >
                        <IconUpload data-icon="inline-start" />
                        {t('admin.media.upload')}
                    </Button>
                    <UrlPopoverButton
                        icon={IconBrandYoutube}
                        buttonLabel={t('admin.media.add_link')}
                        fieldLabel={t('admin.media.link')}
                        submitLabel={t('admin.media.add_link')}
                        placeholder={t('admin.media.link_placeholder')}
                        onSubmit={addLink}
                    />
                </CardAction>
            </CardHeader>
            <CardContent className="flex flex-col gap-4">
                <ToggleGroup
                    variant="outline"
                    size="sm"
                    value={[filter]}
                    onValueChange={(value) => {
                        const next = (value[0] ?? 'all') as MediaFilter;

                        router.get(
                            content.index.url({
                                query: {
                                    section: 'media',
                                    type: next === 'all' ? undefined : next,
                                },
                            }),
                            {},
                            {
                                only: ['media', 'mediaType'],
                                reset: ['media'],
                                preserveState: true,
                                replace: true,
                            },
                        );
                    }}
                    aria-label={t('admin.media.filter')}
                >
                    {FILTERS.map((option) => (
                        <ToggleGroupItem key={option} value={option}>
                            {t(`admin.media.filters.${option}`)}
                        </ToggleGroupItem>
                    ))}
                </ToggleGroup>

                {picker.uploading && (
                    <div className="flex flex-col gap-1 text-xs text-muted-foreground">
                        <Progress value={picker.progress} />
                        {t('admin.media.uploading', {
                            percent: picker.progress,
                        })}
                    </div>
                )}
                {(picker.error || errors.media) && (
                    <Alert variant="destructive">
                        <AlertDescription>
                            {picker.error ?? errors.media}
                        </AlertDescription>
                    </Alert>
                )}

                {items.length === 0 ? (
                    <Empty className="border border-dashed">
                        <EmptyHeader>
                            <EmptyMedia variant="icon">
                                <IconPhoto />
                            </EmptyMedia>
                            <EmptyDescription>
                                {t('admin.media.empty')}
                            </EmptyDescription>
                        </EmptyHeader>
                    </Empty>
                ) : (
                    <InfiniteScroll
                        data="media"
                        className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5"
                    >
                        {items.map((item) => (
                            <button
                                key={item.id}
                                type="button"
                                onClick={() => setSelected(item)}
                                className="group flex flex-col gap-1.5 rounded-lg text-left outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
                            >
                                <MediaThumbnail item={item} />
                                <span className="flex items-center gap-1.5 text-xs">
                                    <span className="truncate font-medium">
                                        {item.name}
                                    </span>
                                    {item.usages.length === 0 && (
                                        <Badge variant="outline">
                                            {t('admin.media.not_used_short')}
                                        </Badge>
                                    )}
                                </span>
                            </button>
                        ))}
                    </InfiniteScroll>
                )}
            </CardContent>
            {picker.elements}
            <MediaDetailsDialog
                item={selected}
                onClose={() => setSelected(null)}
            />
        </Card>
    );
}

function MediaThumbnail({ item }: { item: CmsMediaItem }) {
    return (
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
    );
}

function formatSize(bytes: number): string {
    return bytes >= 1024 * 1024
        ? `${(bytes / 1024 / 1024).toFixed(1)} MB`
        : `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

/**
 * One item: large preview, details, alt text, where it's used, delete.
 */
function MediaDetailsDialog({
    item,
    onClose,
}: {
    item: MediaLibraryItem | null;
    onClose: () => void;
}) {
    const { t, locale } = useTranslation();
    const [alt, setAlt] = useState<CmsTranslatedValue>({});
    const [savedAlt, setSavedAlt] = useState<CmsTranslatedValue>({});
    const [copied, setCopied] = useState(false);
    const [currentId, setCurrentId] = useState<number | null>(null);

    if (item && item.id !== currentId) {
        setCurrentId(item.id);
        setAlt(item.alt);
        setSavedAlt(item.alt);
        setCopied(false);
    }

    const altChanged = JSON.stringify(alt) !== JSON.stringify(savedAlt);
    const inUse = (item?.usages.length ?? 0) > 0;

    return (
        <Dialog
            open={item !== null}
            onOpenChange={(open) => !open && onClose()}
        >
            <DialogContent className="sm:max-w-2xl">
                {item && (
                    <>
                        <DialogHeader>
                            <DialogTitle className="truncate">
                                {item.name}
                            </DialogTitle>
                            <DialogDescription>
                                {t(`admin.media.types.${item.type}`)}
                            </DialogDescription>
                        </DialogHeader>
                        <div className="flex max-h-[65vh] flex-col gap-4 overflow-y-auto">
                            <div className="flex aspect-video items-center justify-center overflow-hidden rounded-lg border bg-muted">
                                {item.type === 'image' ? (
                                    <img
                                        src={item.url}
                                        alt=""
                                        className="size-full object-contain"
                                    />
                                ) : item.type === 'video' ? (
                                    <video
                                        src={item.url}
                                        controls
                                        preload="metadata"
                                        className="size-full"
                                    />
                                ) : (
                                    <iframe
                                        src={item.url}
                                        title={item.name}
                                        className="size-full"
                                        allow="encrypted-media; picture-in-picture"
                                        allowFullScreen
                                    />
                                )}
                            </div>

                            <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                                {item.size !== null && (
                                    <>
                                        <dt className="text-muted-foreground">
                                            {t('admin.media.size')}
                                        </dt>
                                        <dd>{formatSize(item.size)}</dd>
                                    </>
                                )}
                                {item.width !== null &&
                                    item.height !== null && (
                                        <>
                                            <dt className="text-muted-foreground">
                                                {t('admin.media.dimensions')}
                                            </dt>
                                            <dd>
                                                {item.width} × {item.height}
                                            </dd>
                                        </>
                                    )}
                                {item.createdAt && (
                                    <>
                                        <dt className="text-muted-foreground">
                                            {t('admin.media.uploaded')}
                                        </dt>
                                        <dd>
                                            {new Intl.DateTimeFormat(locale, {
                                                dateStyle: 'medium',
                                            }).format(new Date(item.createdAt))}
                                        </dd>
                                    </>
                                )}
                            </dl>

                            <div className="flex gap-2">
                                <Input
                                    readOnly
                                    value={item.url}
                                    aria-label={t('admin.media.url')}
                                />
                                <Button
                                    variant="outline"
                                    onClick={() => {
                                        void navigator.clipboard.writeText(
                                            item.url,
                                        );
                                        setCopied(true);
                                    }}
                                >
                                    <IconCopy data-icon="inline-start" />
                                    {copied
                                        ? t('admin.media.copied')
                                        : t('admin.media.copy')}
                                </Button>
                            </div>

                            {item.type === 'image' && (
                                <div className="flex flex-col gap-2">
                                    <span className="text-sm font-medium">
                                        {t('admin.media.alt')}
                                    </span>
                                    <LanguageTabs value={alt}>
                                        {(language) => (
                                            <Input
                                                lang={language}
                                                value={alt[language] ?? ''}
                                                onChange={(event) =>
                                                    setAlt({
                                                        ...alt,
                                                        [language]:
                                                            event.target.value,
                                                    })
                                                }
                                                aria-label={`${t('admin.media.alt')} (${t(`admin.content.locales.${language}`)})`}
                                            />
                                        )}
                                    </LanguageTabs>
                                    <Button
                                        className="self-start"
                                        disabled={!altChanged}
                                        onClick={() =>
                                            router.patch(
                                                media.update.url(item.id),
                                                { alt },
                                                {
                                                    preserveScroll: true,
                                                    preserveState: true,
                                                    onSuccess: () =>
                                                        setSavedAlt(alt),
                                                },
                                            )
                                        }
                                    >
                                        {t('admin.media.save')}
                                    </Button>
                                </div>
                            )}

                            <div className="flex flex-col gap-2">
                                <span className="text-sm font-medium">
                                    {t('admin.media.used_in')}
                                </span>
                                {inUse ? (
                                    <ul className="flex flex-col gap-1 text-sm">
                                        {item.usages.map((place) => (
                                            <li
                                                key={`${place.document}-${place.path}`}
                                                className="flex items-center gap-2"
                                            >
                                                <Link
                                                    href={content.show.url({
                                                        cmsDocument:
                                                            place.document,
                                                        path: place.path,
                                                    })}
                                                    className="underline underline-offset-4"
                                                >
                                                    {place.label}
                                                </Link>
                                                {!place.published && (
                                                    <Badge variant="secondary">
                                                        {t('admin.media.draft')}
                                                    </Badge>
                                                )}
                                            </li>
                                        ))}
                                    </ul>
                                ) : (
                                    <p className="text-sm text-muted-foreground">
                                        {t('admin.media.not_used')}
                                    </p>
                                )}
                            </div>
                        </div>
                        <DialogFooter>
                            {inUse && (
                                <p className="mr-auto text-xs text-muted-foreground">
                                    {t('admin.media.in_use_hint')}
                                </p>
                            )}
                            <AlertDialog>
                                <AlertDialogTrigger
                                    render={
                                        <Button
                                            variant="destructive"
                                            disabled={inUse}
                                        />
                                    }
                                >
                                    <IconTrash data-icon="inline-start" />
                                    {t('admin.media.delete')}
                                </AlertDialogTrigger>
                                <AlertDialogContent>
                                    <AlertDialogHeader>
                                        <AlertDialogTitle>
                                            {t('admin.media.delete_confirm')}
                                        </AlertDialogTitle>
                                    </AlertDialogHeader>
                                    <AlertDialogFooter>
                                        <AlertDialogCancel>
                                            {t('admin.content.cancel')}
                                        </AlertDialogCancel>
                                        <AlertDialogAction
                                            variant="destructive"
                                            onClick={() =>
                                                router.delete(
                                                    media.destroy.url(item.id),
                                                    {
                                                        preserveScroll: true,
                                                        onSuccess: () => {
                                                            onClose();
                                                            reloadMedia();
                                                        },
                                                    },
                                                )
                                            }
                                        >
                                            {t('admin.media.delete')}
                                        </AlertDialogAction>
                                    </AlertDialogFooter>
                                </AlertDialogContent>
                            </AlertDialog>
                        </DialogFooter>
                    </>
                )}
            </DialogContent>
        </Dialog>
    );
}
