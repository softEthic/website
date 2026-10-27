import { TextField } from '@/components/auth/register/text-field';
import type {
    RegisterData,
    RegisterStepProps,
} from '@/components/auth/register/types';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
    FieldLegend,
    FieldSet,
} from '@/components/ui/field';
import { useTranslation } from '@/lib/i18n';

const TEAMS: RegisterData['impact_teams'] = [
    'it',
    'marketing',
    'governance',
    'pmo',
    'other',
];

/**
 * Step 4: interests and preferences (AUTH-REG-07).
 */
export function InterestsStep({ form }: RegisterStepProps) {
    const { t } = useTranslation();
    const teamsError =
        form.errors.impact_teams ??
        Object.entries(form.errors).find(([key]) =>
            key.startsWith('impact_teams.'),
        )?.[1];

    function toggle(
        team: RegisterData['impact_teams'][number],
        checked: boolean,
    ) {
        const teams = checked
            ? [...form.data.impact_teams, team]
            : form.data.impact_teams.filter((current) => current !== team);

        form.setData((data) => ({
            ...data,
            impact_teams: TEAMS.filter((candidate) =>
                teams.includes(candidate),
            ),
            impact_team_other: teams.includes('other')
                ? data.impact_team_other
                : '',
        }));
    }

    return (
        <FieldGroup>
            <TextField
                form={form}
                name="mission_interest"
                label={t('pages.register.fields.mission_interest')}
                multiline
                required
                maxLength={2000}
            />
            <FieldSet data-invalid={!!teamsError}>
                <FieldLegend variant="label">
                    {t('pages.register.fields.impact_teams')}
                    <span aria-hidden="true"> *</span>
                </FieldLegend>
                <FieldGroup className="gap-3">
                    {TEAMS.map((team) => (
                        <Field key={team} orientation="horizontal">
                            <Checkbox
                                id={`team-${team}`}
                                checked={form.data.impact_teams.includes(team)}
                                aria-invalid={!!teamsError}
                                onCheckedChange={(checked) =>
                                    toggle(team, checked === true)
                                }
                            />
                            <FieldLabel
                                htmlFor={`team-${team}`}
                                className="font-normal"
                            >
                                {t(`pages.register.teams.${team}`)}
                            </FieldLabel>
                        </Field>
                    ))}
                </FieldGroup>
                <FieldError>{teamsError}</FieldError>
            </FieldSet>
            {form.data.impact_teams.includes('other') && (
                <TextField
                    form={form}
                    name="impact_team_other"
                    label={t('pages.register.fields.impact_team_other')}
                    required
                    maxLength={255}
                />
            )}
        </FieldGroup>
    );
}
