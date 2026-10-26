import { Link, router, useForm } from '@inertiajs/react';
import { IconChevronRight, IconExternalLink } from '@tabler/icons-react';
import type { FormEvent } from 'react';
import { CmsFieldInput } from '@/components/app/cms/cms-field-input';
import { SortableTable } from '@/components/app/cms/sortable-table';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { FieldGroup, FieldLegend, FieldSet } from '@/components/ui/field';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import type {
    CmsEditorField,
    CmsEditorInput,
    CmsEditorLink,
    CmsFormScreen,
} from '@/types';

type FormScreenProps = {
    documentKey: string;
    path: string;
    screen: CmsFormScreen;
};

/**
 * Values are shaped by the schema (text, `{en, fr}`, `{src, alt}`, groups),
 * so the form treats them as opaque; `any` also keeps Inertia's recursive
 * form types from expanding without end.
 */
// eslint-disable-next-line @typescript-eslint/no-explicit-any
type FormValues = Record<string, any>;

/**
 * A form for one place in a document: its inputs and inline fieldsets, the
 * page's sections (on the document itself), and links to deeper screens.
 * Saving only changes the draft.
 */
export function FormScreen({ documentKey, path, screen }: FormScreenProps) {
    const { t } = useTranslation();
    const form = useForm<FormValues>(
        content.update({ cmsDocument: documentKey, path }),
        screen.values as FormValues,
    );

    const inputs = screen.fields.filter(
        (field): field is Exclude<CmsEditorField, CmsEditorLink> =>
            field.kind !== 'link',
    );
    const links = screen.fields.filter(
        (field): field is CmsEditorLink => field.kind === 'link',
    );

    function submit(event: FormEvent) {
        event.preventDefault();
        form.submit({ preserveScroll: true });
    }

    function errorFor(name: string): string | undefined {
        const errors = form.errors as Record<string, string | undefined>;
        const key = Object.keys(errors).find(
            (errorKey) => errorKey === name || errorKey.startsWith(`${name}.`),
        );

        return key ? errors[key] : undefined;
    }

    function renderInput(field: CmsEditorInput, prefix?: string) {
        const name = prefix ? `${prefix}.${field.name}` : field.name;
        const value = prefix
            ? (form.data[prefix] as FormValues | undefined)?.[field.name]
            : form.data[field.name];

        return (
            <CmsFieldInput
                key={name}
                field={field}
                name={name}
                value={value}
                error={errorFor(name)}
                onChange={(next) => form.setData(name, next)}
                onBlur={() => form.validate(name)}
            />
        );
    }

    return (
        <div className="flex flex-col gap-6">
            {screen.sections && (
                <Card>
                    <CardHeader>
                        <CardTitle>{t('admin.content.sections')}</CardTitle>
                        <CardDescription>
                            {t('admin.content.sections_description')}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <SortableTable
                            nameLabel={t('admin.content.sections')}
                            rows={screen.sections.map((section) => ({
                                ...section,
                                href: content.show.url({
                                    cmsDocument: documentKey,
                                    path: section.path,
                                }),
                            }))}
                            onChange={(rows) => {
                                const sections = rows.map((row) => ({
                                    key: row.key,
                                    hidden: row.hidden,
                                }));

                                router
                                    .optimistic<{ screen: CmsFormScreen }>(
                                        (props) => ({
                                            screen: {
                                                ...props.screen,
                                                sections: rows.map((row) => ({
                                                    key: row.key,
                                                    label: row.label,
                                                    path: row.key,
                                                    hidden: row.hidden,
                                                })),
                                            },
                                        }),
                                    )
                                    .put(
                                        content.sections.url({
                                            cmsDocument: documentKey,
                                        }),
                                        { sections },
                                        { preserveScroll: true },
                                    );
                            }}
                        />
                    </CardContent>
                </Card>
            )}

            {inputs.length > 0 && (
                <form onSubmit={submit}>
                    <Card>
                        <CardContent>
                            <FieldGroup>
                                {inputs.map((field) =>
                                    field.kind === 'input' ? (
                                        renderInput(field)
                                    ) : (
                                        <FieldSet key={field.name}>
                                            <div className="flex items-center justify-between gap-2">
                                                <FieldLegend>
                                                    {field.label}
                                                </FieldLegend>
                                                <Button
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    render={
                                                        <Link
                                                            href={content.show.url(
                                                                {
                                                                    cmsDocument:
                                                                        documentKey,
                                                                    path: field.path,
                                                                },
                                                            )}
                                                        />
                                                    }
                                                    aria-label={`${t('admin.content.open')}: ${field.label}`}
                                                >
                                                    <IconExternalLink />
                                                </Button>
                                            </div>
                                            <FieldGroup>
                                                {field.fields.map((child) =>
                                                    renderInput(
                                                        child,
                                                        field.name,
                                                    ),
                                                )}
                                            </FieldGroup>
                                        </FieldSet>
                                    ),
                                )}
                            </FieldGroup>
                        </CardContent>
                        <CardFooter className="gap-3">
                            <Button
                                type="submit"
                                disabled={!form.isDirty || form.processing}
                            >
                                {form.processing && (
                                    <Spinner data-icon="inline-start" />
                                )}
                                {form.processing
                                    ? t('admin.content.saving')
                                    : t('admin.content.save')}
                            </Button>
                            {form.isDirty && (
                                <span className="text-sm text-muted-foreground">
                                    {t('admin.content.unsaved')}
                                </span>
                            )}
                        </CardFooter>
                    </Card>
                </form>
            )}

            {links.length > 0 && (
                <div className="grid gap-3 sm:grid-cols-2">
                    {links.map((link) => (
                        <Link
                            key={link.name}
                            href={content.show.url({
                                cmsDocument: documentKey,
                                path: link.path,
                            })}
                            className="rounded-xl focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
                        >
                            <Card size="sm" className="hover:bg-muted/50">
                                <CardHeader>
                                    <CardTitle>{link.label}</CardTitle>
                                    {link.count !== null && (
                                        <CardDescription>
                                            {t('admin.content.items_count', {
                                                count: link.count,
                                            })}
                                        </CardDescription>
                                    )}
                                    <CardAction>
                                        <IconChevronRight className="text-muted-foreground" />
                                    </CardAction>
                                </CardHeader>
                            </Card>
                        </Link>
                    ))}
                </div>
            )}
        </div>
    );
}
