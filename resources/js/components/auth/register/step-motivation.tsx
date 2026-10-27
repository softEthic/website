import { StepPlaceholder } from '@/components/auth/register/step-placeholder';
import type { RegisterStepProps } from '@/components/auth/register/types';

/**
 * Step 2: motivation and availability (AUTH-REG-03). Build the fields here with `props.form` following
 * docs/CONVENTIONS.md › Validate a form live; the wizard validates them on
 * Continue with the step's fields from RegisterRequest::STEPS.
 */
export function MotivationStep(props: RegisterStepProps) {
    void props;

    return (
        <StepPlaceholder
            task="AUTH-REG-03"
            fields={[
                'contribution_idea',
                'commits_extra_time',
                'attends_meetups',
                'preferred_times',
                'availability_hours_per_week',
                'commitment_duration',
            ]}
        />
    );
}
