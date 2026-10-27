<?php

namespace App\Actions;

use App\Enums\SkillProficiency;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Adds a skill to a member's profile (DATA-SKILL-02). The rules live here,
 * not only in the UI: at most 12 skills, picked from the active dictionary
 * (no free text), and each skill once.
 */
class AddUserSkill
{
    public const int MAX_SKILLS = 12;

    /**
     * @param  array{skill_id: mixed, proficiency: mixed, tools?: mixed, is_public?: mixed}  $input
     *
     * @throws ValidationException
     */
    public function handle(User $user, array $input): UserSkill
    {
        $validated = Validator::make($input, [
            'skill_id' => [
                'required',
                'integer',
                Rule::exists('skills', 'id')->where('is_active', true),
                Rule::unique('user_skills', 'skill_id')->where('user_id', $user->id),
            ],
            'proficiency' => ['required', Rule::enum(SkillProficiency::class)],
            'tools' => ['nullable', 'array', 'max:10'],
            'tools.*' => ['string', 'max:40'],
            'is_public' => ['boolean'],
        ], [
            'skill_id.exists' => __('validation.skills.not_in_dictionary'),
            'skill_id.unique' => __('validation.skills.already_added'),
        ])->validate();

        if ($user->skills()->count() >= self::MAX_SKILLS) {
            throw ValidationException::withMessages([
                'skill_id' => __('validation.skills.max', ['max' => self::MAX_SKILLS]),
            ]);
        }

        return $user->skills()->create([
            'skill_id' => $validated['skill_id'],
            'proficiency' => $validated['proficiency'],
            'tools' => array_values($validated['tools'] ?? []) ?: null,
            'is_public' => $validated['is_public'] ?? true,
        ]);
    }
}
