import { Head, Link, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef } from 'react';
import { AuthCard } from '@/components/auth/auth-card';
import { focusFirstInvalid } from '@/components/auth/focus-first-invalid';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { login } from '@/routes';
import password from '@/routes/password';

/**
 * Ask for a reset link (AUTH-PWD-01). Fortify's answer never says whether
 * the email is registered.
 */
export default function ForgotPassword() {
    const { t } = useTranslation();
    const { status } = usePage().props;
    const formRef = useRef<HTMLFormElement>(null);
    const form = useForm({ email: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(password.email.url(), {
            onError: () => focusFirstInvalid(formRef.current),
        });
    }

    return (
        <>
            <Head title={t('pages.auth.forgot_password')} />
            <AuthCard
                title={t('pages.auth.forgot_password')}
                description={t('pages.forgot_password.description')}
                footer={
                    <Link
                        href={login()}
                        className="font-medium text-foreground underline-offset-4 hover:underline"
                    >
                        {t('pages.forgot_password.back')}
                    </Link>
                }
            >
                {status && (
                    <Alert>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}
                <form ref={formRef} onSubmit={submit} noValidate>
                    <FieldGroup>
                        <Field data-invalid={!!form.errors.email}>
                            <FieldLabel htmlFor="email">
                                {t('pages.login.email')}
                            </FieldLabel>
                            <Input
                                id="email"
                                type="email"
                                autoComplete="email"
                                autoFocus
                                value={form.data.email}
                                aria-invalid={!!form.errors.email}
                                onChange={(event) =>
                                    form.setData('email', event.target.value)
                                }
                            />
                            <FieldError>{form.errors.email}</FieldError>
                        </Field>
                        <Button type="submit" disabled={form.processing}>
                            {form.processing && (
                                <Spinner data-icon="inline-start" />
                            )}
                            {t('pages.forgot_password.submit')}
                        </Button>
                    </FieldGroup>
                </form>
            </AuthCard>
        </>
    );
}
