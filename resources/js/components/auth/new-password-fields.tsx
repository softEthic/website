import { IconCheck, IconCircle, IconX } from '@tabler/icons-react';
import { useState } from 'react';
import { PasswordInput } from '@/components/auth/password-input';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldLabel,
} from '@/components/ui/field';
import { Progress } from '@/components/ui/progress';
import { useTranslation } from '@/lib/i18n';
import { cn } from '@/lib/utils';

/**
 * The password rules of decision D2, mirrored from Password::defaults() for
 * instant feedback. The server stays the source of truth (and also checks
 * known breaches in production).
 */
export const PASSWORD_CHECKS = [
    { key: 'length', test: (value: string) => value.length >= 8 },
    { key: 'uppercase', test: (value: string) => /\p{Lu}/u.test(value) },
    { key: 'lowercase', test: (value: string) => /\p{Ll}/u.test(value) },
    { key: 'number', test: (value: string) => /\d/.test(value) },
] as const;

/**
 * 0–100: each rule met counts, and length beyond the minimum adds more.
 */
export function passwordStrength(value: string): number {
    if (value === '') {
        return 0;
    }

    const met = PASSWORD_CHECKS.filter((check) => check.test(value)).length;
    const lengthBonus = value.length >= 14 ? 2 : value.length >= 11 ? 1 : 0;

    return Math.min(100, Math.round(((met + lengthBonus) / 6) * 100));
}

type NewPasswordFieldsProps = {
    password: string;
    confirmation: string;
    onPasswordChange: (value: string) => void;
    onConfirmationChange: (value: string) => void;
    /** Called on blur, e.g. to run Precognition: `form.validate('password')`. */
    onPasswordBlur?: () => void;
    /** Called when the confirmation loses focus, e.g. to re-check the password with it. */
    onConfirmationBlur?: () => void;
    passwordError?: string;
    confirmationError?: string;
    /** `Password::defaults()->toPasswordRulesString()`, for password managers. */
    passwordRules?: string;
    /** Show unmet rules in red, e.g. after a submit attempt. */
    showErrors?: boolean;
    autoComplete?: 'new-password';
};

/**
 * New password + confirmation with live feedback (AUTH-UI-01): a checklist
 * that ticks each rule as the member types, a strength meter, and whether
 * the confirmation matches. Used by registration, reset password and settings.
 */
export function NewPasswordFields({
    password,
    confirmation,
    onPasswordChange,
    onConfirmationChange,
    onPasswordBlur,
    onConfirmationBlur,
    passwordError,
    confirmationError,
    passwordRules,
    showErrors = false,
}: NewPasswordFieldsProps) {
    const { t } = useTranslation();
    const [touched, setTouched] = useState(false);
    const strength = passwordStrength(password);
    const strengthLabel =
        strength >= 80 ? 'strong' : strength >= 50 ? 'fair' : 'weak';
    const flagUnmet = showErrors || touched;
    const matches = confirmation !== '' && confirmation === password;

    return (
        <>
            <Field data-invalid={!!passwordError}>
                <FieldLabel htmlFor="password">
                    {t('pages.password.new')}
                </FieldLabel>
                <PasswordInput
                    id="password"
                    name="password"
                    autoComplete="new-password"
                    value={password}
                    passwordrules={passwordRules}
                    aria-invalid={!!passwordError}
                    aria-describedby="password-checks"
                    onChange={(event) => onPasswordChange(event.target.value)}
                    onBlur={() => {
                        setTouched(true);
                        onPasswordBlur?.();
                    }}
                />
                <div className="flex items-center gap-3">
                    <Progress
                        value={strength}
                        className="flex-1"
                        aria-label={t('pages.password.strength')}
                    />
                    <span className="w-14 text-right text-xs text-muted-foreground">
                        {password !== '' &&
                            t(`pages.password.strengths.${strengthLabel}`)}
                    </span>
                </div>
                <ul
                    id="password-checks"
                    aria-live="polite"
                    className="flex flex-col gap-1 text-sm"
                >
                    {PASSWORD_CHECKS.map((check) => {
                        const met = check.test(password);

                        return (
                            <li
                                key={check.key}
                                className={cn(
                                    'flex items-center gap-2',
                                    met
                                        ? 'text-foreground'
                                        : 'text-muted-foreground',
                                    !met && flagUnmet && 'text-destructive',
                                )}
                            >
                                {met ? (
                                    <IconCheck className="size-4 shrink-0 text-primary" />
                                ) : flagUnmet ? (
                                    <IconX className="size-4 shrink-0" />
                                ) : (
                                    <IconCircle className="size-4 shrink-0" />
                                )}
                                <span>
                                    {t(`pages.password.checks.${check.key}`)}
                                    <span className="sr-only">
                                        {' '}
                                        {met
                                            ? t('pages.password.met')
                                            : t('pages.password.not_met')}
                                    </span>
                                </span>
                            </li>
                        );
                    })}
                </ul>
                <FieldError>{passwordError}</FieldError>
            </Field>
            <Field
                data-invalid={
                    !!confirmationError || (confirmation !== '' && !matches)
                }
            >
                <FieldLabel htmlFor="password_confirmation">
                    {t('pages.password.confirm')}
                </FieldLabel>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autoComplete="new-password"
                    value={confirmation}
                    aria-invalid={
                        !!confirmationError || (confirmation !== '' && !matches)
                    }
                    onChange={(event) =>
                        onConfirmationChange(event.target.value)
                    }
                    onBlur={onConfirmationBlur}
                />
                {confirmation !== '' && (
                    <FieldDescription
                        aria-live="polite"
                        className={cn(!matches && 'text-destructive')}
                    >
                        {matches
                            ? t('pages.password.matches')
                            : t('pages.password.mismatch')}
                    </FieldDescription>
                )}
                <FieldError>{confirmationError}</FieldError>
            </Field>
        </>
    );
}
