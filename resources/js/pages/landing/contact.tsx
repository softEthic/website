import { Head, router, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useTranslation } from '@/lib/i18n';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import type { ContactContent } from '@/types/cms.generated';

type ContactFormData = {
    name: string;
    email: string;
    subject: string;
    message: string;
};

export default function Contact({ content }: { content: ContactContent }) {
    const { t } = useTranslation();
    const { status } = usePage().props;

    const form = useForm<ContactFormData>({
        name: '',
        email: '',
        subject: '',
        message: '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();

        router.post('/contact', form.data, {
            onError: (errors) => form.setError(errors),
            onSuccess: () => form.reset(),
        });
    }

    return (
        <>
            <Head title={t('nav.landing.contact')} />

            <section className="bg-linear-to-b from-ctm-sky via-ctm-sky-soft/40 to-white px-4 pt-16 pb-12 text-center">
                <div className="mx-auto flex max-w-3xl flex-col items-center gap-4">
                    <h1 className="text-4xl font-black tracking-tight text-ctm-navy sm:text-5xl">
                        {t('pages.contact_form.title')}
                    </h1>
                    <p className="font-lato text-lg text-blue-950/80">
                        {t('pages.contact_form.description')}
                    </p>
                </div>
            </section>

            <section className="px-4 pb-24 sm:px-6 lg:px-8">
                <div className="mx-auto grid max-w-5xl gap-8 lg:grid-cols-2">
                    <div className="flex flex-col gap-8">
                        {content.sections.includes('intro') && (
                            <div className="space-y-3">
                                <h2 className="text-2xl font-bold text-ctm-navy">
                                    {content.intro.heading}
                                </h2>
                                {content.intro.body && (
                                    <p className="text-muted-foreground">
                                        {content.intro.body}
                                    </p>
                                )}
                            </div>
                        )}

                        {content.sections.includes('location') && (
                            <div className="space-y-3">
                                <h2 className="text-2xl font-bold text-ctm-navy">
                                    {content.location.heading}
                                </h2>
                                {content.location.directions && (
                                    <p className="text-muted-foreground">
                                        {content.location.directions}
                                    </p>
                                )}
                            </div>
                        )}
                    </div>

                    <Card>
                        <CardHeader>
                            <CardTitle>
                                {t('pages.contact_form.title')}
                            </CardTitle>
                            <CardDescription>
                                {t('pages.contact_form.description')}
                            </CardDescription>
                        </CardHeader>

                        <CardContent className="flex flex-col gap-4">
                            {status && (
                                <Alert>
                                    <AlertDescription>
                                        {status}
                                    </AlertDescription>
                                </Alert>
                            )}

                            <form onSubmit={submit}>
                                <FieldGroup>
                                    <Field
                                        data-invalid={Boolean(form.errors.name)}
                                    >
                                        <FieldLabel htmlFor="name">
                                            {t(
                                                'pages.contact_form.fields.name',
                                            )}
                                        </FieldLabel>
                                        <Input
                                            id="name"
                                            autoComplete="name"
                                            value={form.data.name}
                                            aria-invalid={Boolean(
                                                form.errors.name,
                                            )}
                                            onChange={(event) =>
                                                form.setData(
                                                    'name',
                                                    event.target.value,
                                                )
                                            }
                                        />
                                        <FieldError>
                                            {form.errors.name}
                                        </FieldError>
                                    </Field>

                                    <Field
                                        data-invalid={Boolean(
                                            form.errors.email,
                                        )}
                                    >
                                        <FieldLabel htmlFor="email">
                                            {t(
                                                'pages.contact_form.fields.email',
                                            )}
                                        </FieldLabel>
                                        <Input
                                            id="email"
                                            type="email"
                                            autoComplete="email"
                                            value={form.data.email}
                                            aria-invalid={Boolean(
                                                form.errors.email,
                                            )}
                                            onChange={(event) =>
                                                form.setData(
                                                    'email',
                                                    event.target.value,
                                                )
                                            }
                                        />
                                        <FieldError>
                                            {form.errors.email}
                                        </FieldError>
                                    </Field>

                                    <Field
                                        data-invalid={Boolean(
                                            form.errors.subject,
                                        )}
                                    >
                                        <FieldLabel htmlFor="subject">
                                            {t(
                                                'pages.contact_form.fields.subject',
                                            )}
                                        </FieldLabel>
                                        <Input
                                            id="subject"
                                            value={form.data.subject}
                                            aria-invalid={Boolean(
                                                form.errors.subject,
                                            )}
                                            onChange={(event) =>
                                                form.setData(
                                                    'subject',
                                                    event.target.value,
                                                )
                                            }
                                        />
                                        <FieldError>
                                            {form.errors.subject}
                                        </FieldError>
                                    </Field>

                                    <Field
                                        data-invalid={Boolean(
                                            form.errors.message,
                                        )}
                                    >
                                        <FieldLabel htmlFor="message">
                                            {t(
                                                'pages.contact_form.fields.message',
                                            )}
                                        </FieldLabel>
                                        <textarea
                                            id="message"
                                            rows={6}
                                            className="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                            value={form.data.message}
                                            aria-invalid={Boolean(
                                                form.errors.message,
                                            )}
                                            onChange={(event) =>
                                                form.setData(
                                                    'message',
                                                    event.target.value,
                                                )
                                            }
                                        />
                                        <FieldError>
                                            {form.errors.message}
                                        </FieldError>
                                    </Field>

                                    <Button
                                        type="submit"
                                        disabled={form.processing}
                                    >
                                        {form.processing && (
                                            <Spinner data-icon="inline-start" />
                                        )}
                                        {t('pages.contact_form.submit')}
                                    </Button>
                                </FieldGroup>
                            </form>
                        </CardContent>
                    </Card>
                </div>
            </section>
        </>
    );
}
