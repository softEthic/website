import { StepPlaceholder } from '@/components/auth/register/step-placeholder';
import type { RegisterStepProps } from '@/components/auth/register/types';

/**
 * Step 1: personal information and account (AUTH-REG-02). Build the fields here with `props.form` following
 * docs/CONVENTIONS.md › Validate a form live; the wizard validates them on
 * Continue with the step's fields from RegisterRequest::STEPS.
 */
export function AccountStep(props: RegisterStepProps) {
    void props;

    return (
        <StepPlaceholder
            task="AUTH-REG-02"
            fields={[
                'first_name',
                'last_name',
                'email',
                'phone',
                'address',
                'password',
            ]}
        />
    );
}
