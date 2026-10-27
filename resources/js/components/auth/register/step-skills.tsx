import { Fragment, useMemo } from 'react';
import { TextField } from '@/components/auth/register/text-field';
import type { RegisterStepProps } from '@/components/auth/register/types';
import {
    Combobox,
    ComboboxChip,
    ComboboxChips,
    ComboboxChipsInput,
    ComboboxCollection,
    ComboboxContent,
    ComboboxEmpty,
    ComboboxGroup,
    ComboboxItem,
    ComboboxLabel,
    ComboboxList,
    ComboboxSeparator,
    ComboboxValue,
    useComboboxAnchor,
} from '@/components/ui/combobox';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { useTranslation } from '@/lib/i18n';

type Skill = { id: number; name: string };

/**
 * Step 3: skills and experience (AUTH-REG-04). Skills come from the
 * dictionary, grouped by category; 1 to 3 now, up to 12 later in the profile.
 */
export function SkillsStep({
    form,
    skillCategories,
    maxSkills,
}: RegisterStepProps) {
    const { t } = useTranslation();
    const anchor = useComboboxAnchor();
    const groups = useMemo(
        () =>
            skillCategories.map((category) => ({
                value: category.name,
                items: category.skills,
            })),
        [skillCategories],
    );
    const skillsById = useMemo(
        () =>
            new Map<number, Skill>(
                skillCategories.flatMap((category) =>
                    category.skills.map((skill) => [skill.id, skill]),
                ),
            ),
        [skillCategories],
    );
    const selected = form.data.skills.flatMap((id) => skillsById.get(id) ?? []);
    const skillsError =
        form.errors.skills ??
        Object.entries(form.errors).find(([key]) =>
            key.startsWith('skills.'),
        )?.[1];

    return (
        <FieldGroup>
            <TextField
                form={form}
                name="education_background"
                label={t('pages.register.fields.education_background')}
                multiline
                required
                maxLength={2000}
            />
            <TextField
                form={form}
                name="professional_experience"
                label={t('pages.register.fields.professional_experience')}
                multiline
                required
                maxLength={2000}
            />
            <Field data-invalid={!!skillsError}>
                <FieldLabel htmlFor="skills">
                    {t('pages.register.fields.skills')}
                    <span aria-hidden="true"> *</span>
                </FieldLabel>
                <Combobox
                    multiple
                    autoHighlight
                    items={groups}
                    value={selected}
                    itemToStringValue={(skill: Skill) => skill.name}
                    isItemEqualToValue={(item: Skill, value: Skill) =>
                        item.id === value.id
                    }
                    onValueChange={(skills: Skill[]) => {
                        form.setData(
                            'skills',
                            skills.slice(0, maxSkills).map((skill) => skill.id),
                        );
                        form.validate({ only: ['skills', 'skills.*'] });
                    }}
                >
                    <ComboboxChips ref={anchor} aria-invalid={!!skillsError}>
                        <ComboboxValue>
                            {(values: Skill[]) => (
                                <Fragment>
                                    {values.map((skill) => (
                                        <ComboboxChip key={skill.id}>
                                            {skill.name}
                                        </ComboboxChip>
                                    ))}
                                    {values.length < maxSkills && (
                                        <ComboboxChipsInput
                                            id="skills"
                                            placeholder={t(
                                                'pages.register.help.skills_placeholder',
                                            )}
                                        />
                                    )}
                                </Fragment>
                            )}
                        </ComboboxValue>
                    </ComboboxChips>
                    <ComboboxContent anchor={anchor}>
                        <ComboboxEmpty>
                            {t('pages.register.help.skills_empty')}
                        </ComboboxEmpty>
                        <ComboboxList>
                            {(
                                group: (typeof groups)[number],
                                index: number,
                            ) => (
                                <ComboboxGroup
                                    key={group.value}
                                    items={group.items}
                                >
                                    <ComboboxLabel>{group.value}</ComboboxLabel>
                                    <ComboboxCollection>
                                        {(skill: Skill) => (
                                            <ComboboxItem
                                                key={skill.id}
                                                value={skill}
                                            >
                                                {skill.name}
                                            </ComboboxItem>
                                        )}
                                    </ComboboxCollection>
                                    {index < groups.length - 1 && (
                                        <ComboboxSeparator />
                                    )}
                                </ComboboxGroup>
                            )}
                        </ComboboxList>
                    </ComboboxContent>
                </Combobox>
                <FieldDescription>
                    {t('pages.register.help.skills', { max: maxSkills })}
                </FieldDescription>
                <FieldError>{skillsError}</FieldError>
            </Field>
            <TextField
                form={form}
                name="previous_volunteer_experience"
                label={t('pages.register.fields.previous_volunteer_experience')}
                multiline
                maxLength={2000}
            />
        </FieldGroup>
    );
}
