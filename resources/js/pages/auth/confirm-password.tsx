import { Head, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef } from 'react';
import { AuthCard } from '@/components/auth/auth-card';
import { focusFirstInvalid } from '@/components/auth/focus-first-invalid';
import { PasswordInput } from '@/components/auth/password-input';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import confirm from '@/routes/password/confirm';

/**
 * Re-enter the password before a sensitive action (AUTH-PWD-04); Fortify then
 * returns to the page that asked for it.
 */
export default function ConfirmPassword() {
    const { t } = useTranslation();
    const formRef = useRef<HTMLFormElement>(null);
    const form = useForm({ password: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(confirm.store.url(), {
            onError: () => focusFirstInvalid(formRef.current),
            onFinish: () => form.reset('password'),
        });
    }

    return (
        <>
            <Head title={t('pages.auth.confirm_password')} />
            <AuthCard
                title={t('pages.auth.confirm_password')}
                description={t('pages.confirm_password.description')}
            >
                <form ref={formRef} onSubmit={submit} noValidate>
                    <FieldGroup>
                        <Field data-invalid={!!form.errors.password}>
                            <FieldLabel htmlFor="password">
                                {t('pages.login.password')}
                            </FieldLabel>
                            <PasswordInput
                                id="password"
                                autoComplete="current-password"
                                autoFocus
                                value={form.data.password}
                                aria-invalid={!!form.errors.password}
                                onChange={(event) =>
                                    form.setData('password', event.target.value)
                                }
                            />
                            <FieldError>{form.errors.password}</FieldError>
                        </Field>
                        <Button type="submit" disabled={form.processing}>
                            {form.processing && (
                                <Spinner data-icon="inline-start" />
                            )}
                            {t('pages.confirm_password.submit')}
                        </Button>
                    </FieldGroup>
                </form>
            </AuthCard>
        </>
    );
}
