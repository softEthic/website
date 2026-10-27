import {
    ImageInput,
    type CmsImageValue,
} from '@/components/app/cms/image-input';
import { LanguageTabs } from '@/components/app/cms/language-tabs';
import {
    VideoInput,
    type CmsVideoValue,
} from '@/components/app/cms/video-input';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Skeleton } from '@/components/ui/skeleton';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/lib/i18n';
import { lazy, Suspense } from 'react';
import type { CmsEditorInput, CmsTranslatedValue } from '@/types';

/**
 * The rich-text editor is large, so it loads only when a Markdown field is shown.
 */
const MarkdownEditor = lazy(() =>
    import('@/components/app/cms/markdown-editor').then((module) => ({
        default: module.MarkdownEditor,
    })),
);

type CmsFieldInputProps = {
    field: CmsEditorInput;
    /** Dot path of the value in the form, e.g. `seo.title`. */
    name: string;
    value: unknown;
    error?: string;
    onChange: (value: unknown) => void;
    onBlur: () => void;
};

/**
 * One input for a CMS field, chosen from its type. Add a case here when the
 * schema gets a new field type; nothing else in the editor changes.
 */
export function CmsFieldInput({
    field,
    name,
    value,
    error,
    onChange,
    onBlur,
}: CmsFieldInputProps) {
    const id = `cms-${name.replaceAll('.', '-')}`;
    const label = field.required ? `${field.label} *` : field.label;

    switch (field.type) {
        case 'translated_text':
        case 'translated_textarea':
        case 'markdown':
            return (
                <TranslatedInput
                    id={id}
                    label={label}
                    multiline={field.type !== 'translated_text'}
                    markdown={field.type === 'markdown'}
                    max={field.max}
                    help={field.help}
                    value={(value ?? {}) as CmsTranslatedValue}
                    error={error}
                    onChange={onChange}
                    onBlur={onBlur}
                />
            );

        case 'image':
            return (
                <ImageInput
                    id={id}
                    label={label}
                    value={(value ?? { src: null, alt: {} }) as CmsImageValue}
                    error={error}
                    onChange={onChange}
                    onBlur={onBlur}
                />
            );

        case 'video':
            return (
                <VideoInput
                    id={id}
                    label={label}
                    value={
                        (value ?? { src: null, poster: null }) as CmsVideoValue
                    }
                    error={error}
                    onChange={onChange}
                    onBlur={onBlur}
                />
            );

        case 'boolean':
            return (
                <Field orientation="horizontal" data-invalid={!!error}>
                    <Switch
                        id={id}
                        checked={value === true}
                        onCheckedChange={(checked) => {
                            onChange(checked);
                            onBlur();
                        }}
                        aria-invalid={!!error}
                    />
                    <FieldLabel htmlFor={id}>{label}</FieldLabel>
                    {field.help && (
                        <FieldDescription>{field.help}</FieldDescription>
                    )}
                    <FieldError>{error}</FieldError>
                </Field>
            );

        case 'select':
            return (
                <Field data-invalid={!!error}>
                    <FieldLabel htmlFor={id}>{label}</FieldLabel>
                    <Select
                        items={field.options ?? []}
                        value={typeof value === 'string' ? value : null}
                        onValueChange={(selected) => {
                            onChange(selected);
                            onBlur();
                        }}
                    >
                        <SelectTrigger
                            id={id}
                            className="w-full sm:w-64"
                            aria-invalid={!!error}
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                {field.options?.map((option) => (
                                    <SelectItem
                                        key={option.value}
                                        value={option.value}
                                    >
                                        {option.label}
                                    </SelectItem>
                                ))}
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                    {field.help && (
                        <FieldDescription>{field.help}</FieldDescription>
                    )}
                    <FieldError>{error}</FieldError>
                </Field>
            );

        case 'textarea':
            return (
                <Field data-invalid={!!error}>
                    <FieldLabel htmlFor={id}>{label}</FieldLabel>
                    <Textarea
                        id={id}
                        value={typeof value === 'string' ? value : ''}
                        maxLength={field.max ?? undefined}
                        onChange={(event) => onChange(event.target.value)}
                        onBlur={onBlur}
                        aria-invalid={!!error}
                    />
                    {field.help && (
                        <FieldDescription>{field.help}</FieldDescription>
                    )}
                    <FieldError>{error}</FieldError>
                </Field>
            );

        default:
            return (
                <Field data-invalid={!!error}>
                    <FieldLabel htmlFor={id}>{label}</FieldLabel>
                    <Input
                        id={id}
                        type={
                            field.type === 'url' || field.type === 'email'
                                ? field.type
                                : field.type === 'number'
                                  ? 'number'
                                  : 'text'
                        }
                        value={
                            typeof value === 'string' ||
                            typeof value === 'number'
                                ? value
                                : ''
                        }
                        maxLength={field.max ?? undefined}
                        onChange={(event) => onChange(event.target.value)}
                        onBlur={onBlur}
                        aria-invalid={!!error}
                    />
                    {field.help && (
                        <FieldDescription>{field.help}</FieldDescription>
                    )}
                    <FieldError>{error}</FieldError>
                </Field>
            );
    }
}

type TranslatedInputProps = {
    id: string;
    label: string;
    multiline: boolean;
    markdown: boolean;
    max: number | null;
    help?: string | null;
    value: CmsTranslatedValue;
    error?: string;
    onChange: (value: CmsTranslatedValue) => void;
    onBlur: () => void;
};

/**
 * Text in every language, one tab per language. Markdown fields get the
 * rich-text editor.
 */
function TranslatedInput({
    id,
    label,
    multiline,
    markdown,
    max,
    help,
    value,
    error,
    onChange,
    onBlur,
}: TranslatedInputProps) {
    const { t } = useTranslation();
    const Control = multiline ? Textarea : Input;

    return (
        <Field data-invalid={!!error}>
            <FieldLabel>{label}</FieldLabel>
            <LanguageTabs value={value}>
                {(locale) => {
                    const localeLabel = `${label} (${t(`admin.content.locales.${locale}`)})`;
                    const update = (text: string) =>
                        onChange({ ...value, [locale]: text });

                    return markdown ? (
                        <Suspense
                            fallback={<Skeleton className="h-52 w-full" />}
                        >
                            <MarkdownEditor
                                id={`${id}-${locale}`}
                                lang={locale}
                                label={localeLabel}
                                value={value[locale] ?? ''}
                                invalid={!!error}
                                onChange={update}
                                onBlur={onBlur}
                            />
                        </Suspense>
                    ) : (
                        <Control
                            id={`${id}-${locale}`}
                            lang={locale}
                            value={value[locale] ?? ''}
                            maxLength={max ?? undefined}
                            onChange={(event) => update(event.target.value)}
                            onBlur={onBlur}
                            aria-label={localeLabel}
                            aria-invalid={!!error}
                        />
                    );
                }}
            </LanguageTabs>
            {help && <FieldDescription>{help}</FieldDescription>}
            <FieldError>{error}</FieldError>
        </Field>
    );
}
