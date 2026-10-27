import type { InertiaPrecognitiveFormProps } from '@inertiajs/react';

/**
 * Everything the Join Us form submits (App\Http\Requests\Auth\RegisterRequest).
 */
export type RegisterData = {
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    address: string;
    password: string;
    password_confirmation: string;
    contribution_idea: string;
    commits_extra_time: boolean;
    attends_meetups: boolean;
    preferred_times: string;
    availability_hours_per_week: number | '';
    commitment_duration: '' | 'short_term' | 'long_term' | 'not_sure';
    education_background: string;
    professional_experience: string;
    skills: number[];
    previous_volunteer_experience: string;
    mission_interest: string;
    impact_teams: ('it' | 'marketing' | 'governance' | 'pmo' | 'other')[];
    impact_team_other: string;
    agreements: Record<string, boolean>;
};

export type RegisterForm = InertiaPrecognitiveFormProps<RegisterData>;

export type SkillCategory = {
    id: number;
    name: string;
    skills: { id: number; name: string }[];
};

export type AgreementLink = { key: string; url: string };

/**
 * What every step component receives from the wizard (AUTH-REG-01).
 */
export type RegisterStepProps = {
    form: RegisterForm;
    skillCategories: SkillCategory[];
    maxSkills: number;
    agreements: AgreementLink[];
    passwordRules: string;
};

export const emptyRegisterData = (
    agreements: AgreementLink[],
): RegisterData => ({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    address: '',
    password: '',
    password_confirmation: '',
    contribution_idea: '',
    commits_extra_time: false,
    attends_meetups: false,
    preferred_times: '',
    availability_hours_per_week: '',
    commitment_duration: '',
    education_background: '',
    professional_experience: '',
    skills: [],
    previous_volunteer_experience: '',
    mission_interest: '',
    impact_teams: [],
    impact_team_other: '',
    agreements: Object.fromEntries(
        agreements.map((agreement) => [agreement.key, false]),
    ),
});
