import { Link } from '@inertiajs/react';
import { NewPasswordFields } from '@/components/auth/new-password-fields';
import { TextField } from '@/components/auth/register/text-field';
import type { RegisterStepProps } from '@/components/auth/register/types';
import { FieldGroup } from '@/components/ui/field';
import { useTranslation } from '@/lib/i18n';
import { login } from '@/routes';

/**
 * Step 1: personal information and account (AUTH-REG-02).
 */
export function AccountStep({ form, passwordRules }: RegisterStepProps) {
    const { t } = useTranslation();

    return (
        <FieldGroup>
            <div className="grid gap-4 sm:grid-cols-2">
                <TextField
                    form={form}
                    name="first_name"
                    label={t('pages.register.fields.first_name')}
                    autoComplete="given-name"
                    required
                    maxLength={100}
                />
                <TextField
                    form={form}
                    name="last_name"
                    label={t('pages.register.fields.last_name')}
                    autoComplete="family-name"
                    required
                    maxLength={100}
                />
            </div>
            <p className="-mt-3 text-sm text-muted-foreground">
                {t('pages.register.help.name')}
            </p>
            <TextField
                form={form}
                name="email"
                type="email"
                label={t('pages.register.fields.email')}
                autoComplete="email"
                required
                description={
                    form.errors.email ? (
                        <Link
                            href={login()}
                            className="font-medium underline underline-offset-4"
                        >
                            {t('pages.auth.login')}
                        </Link>
                    ) : undefined
                }
            />
            <TextField
                form={form}
                name="phone"
                type="tel"
                label={t('pages.register.fields.phone')}
                autoComplete="tel"
                required
                maxLength={30}
            />
            <TextField
                form={form}
                name="address"
                label={t('pages.register.fields.address')}
                autoComplete="street-address"
                required
                maxLength={255}
                description={t('pages.register.help.address')}
            />
            <NewPasswordFields
                password={form.data.password}
                confirmation={form.data.password_confirmation}
                onPasswordChange={(value) => form.setData('password', value)}
                onConfirmationChange={(value) =>
                    form.setData('password_confirmation', value)
                }
                // The server checks "confirmed" with the password: wait until the
                // confirmation is typed, then re-check whenever either changes.
                onPasswordBlur={() => {
                    if (form.data.password_confirmation !== '') {
                        form.validate('password');
                    }
                }}
                onConfirmationBlur={() =>
                    form.validate({
                        only: ['password', 'password_confirmation'],
                    })
                }
                passwordError={form.errors.password}
                confirmationError={form.errors.password_confirmation}
                passwordRules={passwordRules}
                showErrors={!!form.errors.password}
            />
        </FieldGroup>
    );
}
