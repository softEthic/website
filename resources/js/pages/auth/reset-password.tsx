import { Head, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef } from 'react';
import { focusFirstInvalid } from '@/components/auth/focus-first-invalid';
import { NewPasswordFields } from '@/components/auth/new-password-fields';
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
import { useTranslation } from '@/lib/i18n';
import password from '@/routes/password';

type ResetPasswordProps = {
    token: string;
    email: string | null;
    passwordRules: string;
};

/**
 * Choose a new password from the emailed link (AUTH-PWD-02). Fortify checks
 * the token and redirects to sign in with a status message.
 */
export default function ResetPassword({
    token,
    email,
    passwordRules,
}: ResetPasswordProps) {
    const { t } = useTranslation();
    const formRef = useRef<HTMLFormElement>(null);
    const form = useForm({
        token,
        email: email ?? '',
        password: '',
        password_confirmation: '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(password.update.url(), {
            onError: () => focusFirstInvalid(formRef.current),
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    }

    return (
        <>
            <Head title={t('pages.auth.reset_password')} />
            <Card>
                <CardHeader>
                    <CardTitle className="text-xl">
                        {t('pages.auth.reset_password')}
                    </CardTitle>
                    <CardDescription>
                        {t('pages.reset_password.description')}
                    </CardDescription>
                </CardHeader>
                <CardContent>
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
                                    value={form.data.email}
                                    aria-invalid={!!form.errors.email}
                                    onChange={(event) =>
                                        form.setData(
                                            'email',
                                            event.target.value,
                                        )
                                    }
                                />
                                <FieldError>{form.errors.email}</FieldError>
                            </Field>
                            <NewPasswordFields
                                password={form.data.password}
                                confirmation={form.data.password_confirmation}
                                onPasswordChange={(value) =>
                                    form.setData('password', value)
                                }
                                onConfirmationChange={(value) =>
                                    form.setData('password_confirmation', value)
                                }
                                passwordError={form.errors.password}
                                confirmationError={
                                    form.errors.password_confirmation
                                }
                                passwordRules={passwordRules}
                                showErrors={form.hasErrors}
                            />
                            <Button type="submit" disabled={form.processing}>
                                {form.processing && (
                                    <Spinner data-icon="inline-start" />
                                )}
                                {t('pages.reset_password.submit')}
                            </Button>
                        </FieldGroup>
                    </form>
                </CardContent>
            </Card>
        </>
    );
}
