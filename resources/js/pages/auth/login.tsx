import { Head, Link, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef } from 'react';
import { focusFirstInvalid } from '@/components/auth/focus-first-invalid';
import { PasswordInput } from '@/components/auth/password-input';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { register } from '@/routes';
import login from '@/routes/login';
import password from '@/routes/password';

/**
 * Sign in (AUTH-LOGIN-01), and the reference example of the auth form
 * pattern (AUTH-UI-02, docs/CONVENTIONS.md › Validate a form live):
 * Precognition validates each field on blur against the server's rules,
 * errors show on the field, and focus moves to the first invalid field.
 */
export default function Login() {
    const { t } = useTranslation();
    const { status } = usePage().props;
    const formRef = useRef<HTMLFormElement>(null);
    const form = useForm(login.store(), {
        email: '',
        password: '',
        remember: false,
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.submit({
            onError: () => focusFirstInvalid(formRef.current),
            onFinish: () => form.reset('password'),
        });
    }

    return (
        <>
            <Head title={t('pages.auth.login')} />
            <Card>
                <CardHeader>
                    <CardTitle className="text-xl">
                        {t('pages.auth.login')}
                    </CardTitle>
                    <CardDescription>
                        {t('pages.login.description')}
                    </CardDescription>
                </CardHeader>
                <CardContent className="flex flex-col gap-4">
                    {status && (
                        <Alert>
                            <AlertDescription>{status}</AlertDescription>
                        </Alert>
                    )}
                    <form ref={formRef} onSubmit={submit} noValidate>
                        <FieldGroup>
                            <Field data-invalid={form.invalid('email')}>
                                <FieldLabel htmlFor="email">
                                    {t('pages.login.email')}
                                </FieldLabel>
                                <Input
                                    id="email"
                                    type="email"
                                    autoComplete="email"
                                    autoFocus
                                    value={form.data.email}
                                    aria-invalid={form.invalid('email')}
                                    onChange={(event) =>
                                        form.setData(
                                            'email',
                                            event.target.value,
                                        )
                                    }
                                    onBlur={() => form.validate('email')}
                                />
                                <FieldError>{form.errors.email}</FieldError>
                            </Field>
                            <Field data-invalid={form.invalid('password')}>
                                <div className="flex items-center justify-between">
                                    <FieldLabel htmlFor="password">
                                        {t('pages.login.password')}
                                    </FieldLabel>
                                    <Link
                                        href={password.request()}
                                        className="text-sm text-muted-foreground underline-offset-4 hover:underline"
                                    >
                                        {t('pages.auth.forgot_password')}
                                    </Link>
                                </div>
                                <PasswordInput
                                    id="password"
                                    autoComplete="current-password"
                                    value={form.data.password}
                                    aria-invalid={form.invalid('password')}
                                    onChange={(event) =>
                                        form.setData(
                                            'password',
                                            event.target.value,
                                        )
                                    }
                                />
                                <FieldError>{form.errors.password}</FieldError>
                            </Field>
                            <Field orientation="horizontal">
                                <Checkbox
                                    id="remember"
                                    checked={form.data.remember}
                                    onCheckedChange={(checked) =>
                                        form.setData(
                                            'remember',
                                            checked === true,
                                        )
                                    }
                                />
                                <FieldLabel
                                    htmlFor="remember"
                                    className="font-normal"
                                >
                                    {t('pages.login.remember')}
                                </FieldLabel>
                            </Field>
                            <Button type="submit" disabled={form.processing}>
                                {form.processing && (
                                    <Spinner data-icon="inline-start" />
                                )}
                                {t('pages.auth.login')}
                            </Button>
                        </FieldGroup>
                    </form>
                </CardContent>
                <CardFooter className="justify-center text-sm text-muted-foreground">
                    {t('pages.login.new_here')}&nbsp;
                    <Link
                        href={register()}
                        className="font-medium text-foreground underline-offset-4 hover:underline"
                    >
                        {t('common.actions.join')}
                    </Link>
                </CardFooter>
            </Card>
        </>
    );
}
