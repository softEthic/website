import { useHttp } from '@inertiajs/react';
import {
    IconBrandYoutube,
    IconLibraryPhoto,
    IconMovie,
    IconPhoto,
    IconTrash,
    IconUpload,
} from '@tabler/icons-react';
import {
    MediaDropzone,
    useMediaPicker,
} from '@/components/app/cms/media-picker';
import { UrlPopoverButton } from '@/components/app/cms/url-popover-button';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldLabel,
} from '@/components/ui/field';
import { useTranslation } from '@/lib/i18n';
import media from '@/routes/admin/media';
import type { CmsMediaItem } from '@/types';

export type CmsVideoValue = { src: string | null; poster: string | null };

type VideoInputProps = {
    id: string;
    label: string;
    value: CmsVideoValue;
    error?: string;
    onChange: (value: CmsVideoValue) => void;
    onBlur: () => void;
};

const EMBED_HOSTS = ['youtube-nocookie.com', 'youtube.com', 'player.vimeo.com'];

const VIDEO_PAGE_HOSTS = [
    'youtube.com',
    'm.youtube.com',
    'youtu.be',
    'youtube-nocookie.com',
    'vimeo.com',
    'player.vimeo.com',
];

/**
 * Whether a link points to a YouTube or Vimeo page (to be embedded) rather
 * than to a video file.
 */
function isVideoPageLink(link: string): boolean {
    try {
        return VIDEO_PAGE_HOSTS.includes(
            new URL(link).hostname.replace(/^www\./, ''),
        );
    } catch {
        return false;
    }
}

/**
 * Whether a video source is a YouTube/Vimeo embed URL (as stored by the
 * media library) rather than a video file.
 */
export function isVideoEmbed(src: string): boolean {
    try {
        const host = new URL(src).hostname.replace(/^www\./, '');

        return EMBED_HOSTS.includes(host);
    } catch {
        return false;
    }
}

/**
 * A video: upload an MP4 (button or drag and drop), pick one from the
 * library, or add a link (YouTube/Vimeo, or a video file URL). Uploaded videos can have a poster
 * image shown before they play.
 */
export function VideoInput({
    id,
    label,
    value,
    error,
    onChange,
    onBlur,
}: VideoInputProps) {
    const { t } = useTranslation();
    const pick = (item: CmsMediaItem) => {
        onChange({
            src: item.url,
            poster: item.type === 'embed' ? null : value.poster,
        });
        onBlur();
    };
    const picker = useMediaPicker('video', pick);
    const embedHttp = useHttp<{ url: string }, { data: CmsMediaItem }>({
        url: '',
    });

    /**
     * YouTube/Vimeo links go to the media library as embeds; any other link
     * is used as a video file.
     */
    async function useLink(link: string): Promise<string | null> {
        if (!isVideoPageLink(link)) {
            onChange({ ...value, src: link });
            onBlur();

            return null;
        }

        embedHttp.transform(() => ({ url: link }));

        try {
            const response = await embedHttp.post(media.embeds.store.url());
            pick(response.data);

            return null;
        } catch {
            return embedHttp.errors.url ?? t('admin.media.errors.network');
        }
    }
    const posterPicker = useMediaPicker('image', (item) => {
        onChange({ ...value, poster: item.url });
        onBlur();
    });
    const src = value.src || null;
    const isEmbed = src !== null && isVideoEmbed(src);
    const uploadError = picker.error ?? error;

    return (
        <Field data-invalid={!!uploadError}>
            <FieldLabel htmlFor={id}>{label}</FieldLabel>
            <div className="flex flex-col gap-4 sm:flex-row">
                <MediaDropzone picker={picker} className="sm:w-72">
                    {src && isEmbed ? (
                        <iframe
                            src={src}
                            title={label}
                            className="size-full"
                            allow="encrypted-media; picture-in-picture"
                            allowFullScreen
                        />
                    ) : src ? (
                        <video
                            src={src}
                            poster={value.poster ?? undefined}
                            controls
                            preload="metadata"
                            className="size-full object-cover"
                        />
                    ) : (
                        <div className="flex flex-col items-center gap-1 p-4 text-center text-xs text-muted-foreground">
                            <IconMovie />
                            {t('admin.media.drop')}
                        </div>
                    )}
                </MediaDropzone>
                <div className="flex min-w-0 flex-1 flex-col gap-3">
                    <div className="flex flex-wrap gap-2">
                        <Button
                            id={id}
                            variant="outline"
                            disabled={picker.uploading}
                            onClick={picker.chooseFile}
                        >
                            <IconUpload data-icon="inline-start" />
                            {src
                                ? t('admin.media.replace')
                                : t('admin.media.upload')}
                        </Button>
                        <UrlPopoverButton
                            icon={IconBrandYoutube}
                            buttonLabel={t('admin.media.add_link')}
                            fieldLabel={t('admin.media.link')}
                            submitLabel={t('admin.media.use_link')}
                            placeholder={t('admin.media.link_placeholder')}
                            hint={t('admin.media.video_link_hint')}
                            onSubmit={useLink}
                        />
                        <Button
                            variant="outline"
                            disabled={picker.uploading}
                            onClick={picker.openLibrary}
                        >
                            <IconLibraryPhoto data-icon="inline-start" />
                            {t('admin.media.library')}
                        </Button>
                        {src && (
                            <Button
                                variant="ghost"
                                onClick={() => {
                                    onChange({ src: null, poster: null });
                                    onBlur();
                                }}
                            >
                                <IconTrash data-icon="inline-start" />
                                {t('admin.media.clear')}
                            </Button>
                        )}
                    </div>
                    <FieldDescription>
                        {t('admin.media.video_hint')}
                    </FieldDescription>
                    <FieldError>{uploadError}</FieldError>
                    {src && !isEmbed && (
                        <div className="flex flex-col gap-2">
                            <span className="text-sm font-medium">
                                {t('admin.media.poster')}
                            </span>
                            <div className="flex items-center gap-3">
                                <MediaDropzone
                                    picker={posterPicker}
                                    className="w-28"
                                >
                                    {value.poster ? (
                                        <img
                                            src={value.poster}
                                            alt=""
                                            className="size-full object-cover"
                                        />
                                    ) : (
                                        <IconPhoto className="text-muted-foreground" />
                                    )}
                                </MediaDropzone>
                                <div className="flex flex-wrap gap-2">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        disabled={posterPicker.uploading}
                                        onClick={posterPicker.chooseFile}
                                    >
                                        <IconUpload data-icon="inline-start" />
                                        {t('admin.media.upload')}
                                    </Button>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        onClick={posterPicker.openLibrary}
                                    >
                                        <IconLibraryPhoto data-icon="inline-start" />
                                        {t('admin.media.library')}
                                    </Button>
                                    {value.poster && (
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onClick={() => {
                                                onChange({
                                                    ...value,
                                                    poster: null,
                                                });
                                                onBlur();
                                            }}
                                        >
                                            {t('admin.media.clear')}
                                        </Button>
                                    )}
                                </div>
                            </div>
                            <FieldDescription>
                                {t('admin.media.poster_hint')}
                            </FieldDescription>
                            <FieldError>{posterPicker.error}</FieldError>
                            {posterPicker.elements}
                        </div>
                    )}
                </div>
            </div>
            {picker.elements}
        </Field>
    );
}
