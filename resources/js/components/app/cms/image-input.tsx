import {
    IconLibraryPhoto,
    IconPhoto,
    IconPhotoOff,
    IconTrash,
    IconUpload,
} from '@tabler/icons-react';
import { useState } from 'react';
import { LanguageTabs } from '@/components/app/cms/language-tabs';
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
import { Input } from '@/components/ui/input';
import { useTranslation } from '@/lib/i18n';
import type { CmsTranslatedValue } from '@/types';

export type CmsImageValue = { src: string | null; alt: CmsTranslatedValue };

type ImageInputProps = {
    id: string;
    label: string;
    value: CmsImageValue;
    error?: string;
    onChange: (value: CmsImageValue) => void;
    onBlur: () => void;
};

/**
 * An image: upload one (button or drag and drop), pick one from the media
 * library or paste a URL, with a live preview and alt text in every language.
 */
export function ImageInput({
    id,
    label,
    value,
    error,
    onChange,
    onBlur,
}: ImageInputProps) {
    const { t } = useTranslation();
    const [failedSrc, setFailedSrc] = useState<string | null>(null);
    const picker = useMediaPicker('image', (item) => {
        onChange({ ...value, src: item.url });
        onBlur();
    });
    const src = value.src || null;
    const uploadError = picker.error ?? error;

    return (
        <Field data-invalid={!!uploadError}>
            <FieldLabel htmlFor={id}>{label}</FieldLabel>
            <div className="flex flex-col gap-4 sm:flex-row">
                <MediaDropzone picker={picker} className="sm:w-64">
                    {src && failedSrc !== src ? (
                        <img
                            src={src}
                            alt={value.alt.en ?? ''}
                            className="size-full object-cover"
                            onError={() => setFailedSrc(src)}
                        />
                    ) : (
                        <div className="flex flex-col items-center gap-1 p-4 text-center text-xs text-muted-foreground">
                            {src ? <IconPhotoOff /> : <IconPhoto />}
                            {src
                                ? t('admin.media.image_failed')
                                : t('admin.media.drop')}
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
                        <Button
                            variant="outline"
                            disabled={picker.uploading}
                            onClick={picker.openLibrary}
                        >
                            <IconLibraryPhoto data-icon="inline-start" />
                            {t('admin.media.library')}
                        </Button>
                        <UrlPopoverButton
                            buttonLabel={t('admin.media.use_url')}
                            fieldLabel={t('admin.media.image_link')}
                            submitLabel={t('admin.media.use_image')}
                            placeholder={t(
                                'admin.media.image_link_placeholder',
                            )}
                            onSubmit={(url) => {
                                onChange({ ...value, src: url });
                                onBlur();

                                return null;
                            }}
                        />
                        {src && (
                            <Button
                                variant="ghost"
                                onClick={() => {
                                    onChange({ src: null, alt: {} });
                                    onBlur();
                                }}
                            >
                                <IconTrash data-icon="inline-start" />
                                {t('admin.media.clear')}
                            </Button>
                        )}
                    </div>
                    <FieldDescription>
                        {t('admin.media.image_hint')}
                    </FieldDescription>
                    <FieldError>{uploadError}</FieldError>
                    {src && (
                        <div className="flex flex-col gap-2">
                            <span className="text-sm font-medium">
                                {t('admin.media.alt')}
                            </span>
                            <LanguageTabs value={value.alt}>
                                {(locale) => (
                                    <Input
                                        lang={locale}
                                        value={value.alt[locale] ?? ''}
                                        onChange={(event) =>
                                            onChange({
                                                ...value,
                                                alt: {
                                                    ...value.alt,
                                                    [locale]:
                                                        event.target.value,
                                                },
                                            })
                                        }
                                        onBlur={onBlur}
                                        aria-label={`${t('admin.media.alt')} (${t(`admin.content.locales.${locale}`)})`}
                                    />
                                )}
                            </LanguageTabs>
                            <FieldDescription>
                                {t('admin.media.alt_hint')}
                            </FieldDescription>
                        </div>
                    )}
                </div>
            </div>
            {picker.elements}
        </Field>
    );
}
