import type { ReactNode } from 'react';
import type {
    RegisterData,
    RegisterForm,
} from '@/components/auth/register/types';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';

type TextKey = {
    [Key in keyof RegisterData]: RegisterData[Key] extends string ? Key : never;
}[keyof RegisterData];

type TextFieldProps = {
    form: RegisterForm;
    name: TextKey;
    label: string;
    description?: ReactNode;
    required?: boolean;
    multiline?: boolean;
    type?: 'text' | 'email' | 'tel';
    autoComplete?: string;
    maxLength?: number;
};

/**
 * A text or textarea field of the Join Us form, validated live on blur
 * (docs/CONVENTIONS.md › Validate a form live).
 */
export function TextField({
    form,
    name,
    label,
    description,
    required = false,
    multiline = false,
    type = 'text',
    autoComplete,
    maxLength,
}: TextFieldProps) {
    const error = form.errors[name];
    const Control = multiline ? Textarea : Input;

    return (
        <Field data-invalid={!!error}>
            <FieldLabel htmlFor={name}>
                {label}
                {required && <span aria-hidden="true"> *</span>}
            </FieldLabel>
            <Control
                id={name}
                type={multiline ? undefined : type}
                autoComplete={autoComplete}
                maxLength={maxLength}
                required={required}
                value={form.data[name]}
                aria-invalid={!!error}
                onChange={(event) => form.setData(name, event.target.value)}
                onBlur={() => form.validate(name)}
            />
            {description && <FieldDescription>{description}</FieldDescription>}
            <FieldError>{error}</FieldError>
        </Field>
    );
}
