import { TextField } from '@/components/auth/register/text-field';
import type {
    RegisterData,
    RegisterStepProps,
} from '@/components/auth/register/types';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Field,
    FieldContent,
    FieldDescription,
    FieldError,
    FieldGroup,
    FieldLabel,
    FieldLegend,
    FieldSet,
} from '@/components/ui/field';
import {
    InputGroup,
    InputGroupAddon,
    InputGroupInput,
    InputGroupText,
} from '@/components/ui/input-group';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import { useTranslation } from '@/lib/i18n';

const DURATIONS: Exclude<RegisterData['commitment_duration'], ''>[] = [
    'short_term',
    'long_term',
    'not_sure',
];

/**
 * Step 2: motivation and availability (AUTH-REG-03).
 */
export function MotivationStep({ form }: RegisterStepProps) {
    const { t } = useTranslation();

    return (
        <FieldGroup>
            <TextField
                form={form}
                name="contribution_idea"
                label={t('pages.register.fields.contribution_idea')}
                multiline
                maxLength={2000}
            />
            {(['commits_extra_time', 'attends_meetups'] as const).map(
                (name) => (
                    <Field key={name} orientation="horizontal">
                        <Checkbox
                            id={name}
                            checked={form.data[name]}
                            onCheckedChange={(checked) =>
                                form.setData(name, checked === true)
                            }
                        />
                        <FieldLabel htmlFor={name} className="font-normal">
                            {t(`pages.register.fields.${name}`)}
                        </FieldLabel>
                    </Field>
                ),
            )}
            <TextField
                form={form}
                name="preferred_times"
                label={t('pages.register.fields.preferred_times')}
                maxLength={255}
            />
            <Field data-invalid={!!form.errors.availability_hours_per_week}>
                <FieldLabel htmlFor="availability_hours_per_week">
                    {t('pages.register.fields.availability_hours_per_week')}
                    <span aria-hidden="true"> *</span>
                </FieldLabel>
                <InputGroup className="sm:max-w-56">
                    <InputGroupInput
                        id="availability_hours_per_week"
                        type="number"
                        inputMode="numeric"
                        min={1}
                        max={40}
                        required
                        value={form.data.availability_hours_per_week}
                        aria-invalid={!!form.errors.availability_hours_per_week}
                        onChange={(event) =>
                            form.setData(
                                'availability_hours_per_week',
                                event.target.value === ''
                                    ? ''
                                    : Number(event.target.value),
                            )
                        }
                        onBlur={() =>
                            form.validate('availability_hours_per_week')
                        }
                    />
                    <InputGroupAddon align="inline-end">
                        <InputGroupText>
                            {t('pages.register.help.hours_per_week')}
                        </InputGroupText>
                    </InputGroupAddon>
                </InputGroup>
                <FieldError>
                    {form.errors.availability_hours_per_week}
                </FieldError>
            </Field>
            <FieldSet data-invalid={!!form.errors.commitment_duration}>
                <FieldLegend variant="label">
                    {t('pages.register.fields.commitment_duration')}
                </FieldLegend>
                <RadioGroup
                    value={form.data.commitment_duration}
                    onValueChange={(value) =>
                        form.setData(
                            'commitment_duration',
                            value as RegisterData['commitment_duration'],
                        )
                    }
                >
                    {DURATIONS.map((duration) => (
                        <Field key={duration} orientation="horizontal">
                            <RadioGroupItem
                                id={`duration-${duration}`}
                                value={duration}
                            />
                            <FieldContent>
                                <FieldLabel
                                    htmlFor={`duration-${duration}`}
                                    className="font-normal"
                                >
                                    {t(`pages.register.durations.${duration}`)}
                                </FieldLabel>
                            </FieldContent>
                        </Field>
                    ))}
                </RadioGroup>
                {form.errors.commitment_duration && (
                    <FieldDescription>
                        {form.errors.commitment_duration}
                    </FieldDescription>
                )}
            </FieldSet>
        </FieldGroup>
    );
}
