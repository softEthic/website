<?php

namespace App\Http\Requests\Auth;

use App\Enums\Agreement;
use App\Enums\CommitmentDuration;
use App\Enums\VolunteerTeam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Every rule of the five-step Join Us form (AUTH-REG-06). The wizard
 * validates one step at a time with Precognition using these same rules
 * (`STEPS` lists each step's fields), then submits everything at once.
 */
class RegisterRequest extends FormRequest
{
    /**
     * Fields of each step, in order, for the wizard's "Continue" (AUTH-REG-01).
     *
     * @var array<int, list<string>>
     */
    public const array STEPS = [
        1 => ['first_name', 'last_name', 'email', 'phone', 'address', 'password', 'password_confirmation'],
        2 => ['contribution_idea', 'commits_extra_time', 'attends_meetups', 'preferred_times', 'availability_hours_per_week', 'commitment_duration'],
        3 => ['education_background', 'professional_experience', 'skills', 'skills.*', 'previous_volunteer_experience'],
        4 => ['mission_interest', 'impact_teams', 'impact_teams.*', 'impact_team_other'],
        5 => ['agreements', 'agreements.*'],
    ];

    /**
     * Skills picked at registration; members add up to 12 later in their profile.
     */
    public const int MAX_SKILLS = 3;

    /**
     * Guests only; enforced by the `guest` route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Emails are stored lowercase, so "Jane@Example.org" and "jane@example.org" are the same account.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $impactTeams = $this->input('impact_teams');

        return [
            // Step 1: personal information and account
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9 +().\-]+$/'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],

            // Step 2: motivation and availability
            'contribution_idea' => ['nullable', 'string', 'max:2000'],
            'commits_extra_time' => ['boolean'],
            'attends_meetups' => ['boolean'],
            'preferred_times' => ['nullable', 'string', 'max:255'],
            'availability_hours_per_week' => ['required', 'integer', 'between:1,40'],
            'commitment_duration' => ['nullable', Rule::enum(CommitmentDuration::class)],

            // Step 3: skills and experience
            'education_background' => ['required', 'string', 'max:2000'],
            'professional_experience' => ['required', 'string', 'max:2000'],
            'skills' => ['required', 'array', 'min:1', 'max:'.self::MAX_SKILLS],
            'skills.*' => ['integer', 'distinct', Rule::exists('skills', 'id')->where('is_active', true)],
            'previous_volunteer_experience' => ['nullable', 'string', 'max:2000'],

            // Step 4: interests and preferences
            'mission_interest' => ['required', 'string', 'max:2000'],
            'impact_teams' => ['required', 'array', 'min:1'],
            'impact_teams.*' => ['distinct', Rule::enum(VolunteerTeam::class)],
            'impact_team_other' => [
                Rule::requiredIf(fn (): bool => is_array($impactTeams) && in_array(VolunteerTeam::Other->value, $impactTeams, true)),
                'nullable',
                'string',
                'max:255',
            ],

            // Step 5: agreements
            'agreements' => ['required', 'array'],
            ...collect(Agreement::cases())
                ->mapWithKeys(fn (Agreement $agreement): array => ["agreements.{$agreement->value}" => ['accepted']])
                ->all(),
        ];
    }

    /**
     * Messages that tell people what to do.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => __('validation.register.email_taken'),
            'phone.regex' => __('validation.register.phone'),
            'agreements.*.accepted' => __('validation.register.agreement'),
        ];
    }

    /**
     * Field labels from the Join Us form.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return collect(array_merge(...array_values(self::STEPS)))
            ->reject(fn (string $field): bool => str_contains($field, '*'))
            ->mapWithKeys(fn (string $field): array => [$field => __("validation.register.attributes.{$field}")])
            ->all();
    }
}
