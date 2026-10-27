import { StepPlaceholder } from '@/components/auth/register/step-placeholder';
import type { RegisterStepProps } from '@/components/auth/register/types';

/**
 * Step 5: agreements and submit (AUTH-REG-08). Build the fields here with `props.form` following
 * docs/CONVENTIONS.md › Validate a form live; the wizard validates them on
 * Continue with the step's fields from RegisterRequest::STEPS.
 */
export function AgreementsStep(props: RegisterStepProps) {
    void props;

    return <StepPlaceholder task="AUTH-REG-08" fields={['agreements']} />;
}
