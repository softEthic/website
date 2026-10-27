import { StepPlaceholder } from '@/components/auth/register/step-placeholder';
import type { RegisterStepProps } from '@/components/auth/register/types';

/**
 * Step 3: skills and experience (AUTH-REG-04). Build the fields here with `props.form` following
 * docs/CONVENTIONS.md › Validate a form live; the wizard validates them on
 * Continue with the step's fields from RegisterRequest::STEPS.
 */
export function SkillsStep(props: RegisterStepProps) {
    void props;

    return (
        <StepPlaceholder
            task="AUTH-REG-04"
            fields={[
                'education_background',
                'professional_experience',
                'skills',
                'previous_volunteer_experience',
            ]}
        />
    );
}
