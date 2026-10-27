<?php

namespace App\Http\Controllers\Auth;

use App\Actions\RegisterMember;
use App\Enums\Agreement;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Join Us form (AUTH-REG): a five-step wizard that submits once.
 */
class RegisterController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('auth/register', [
            'steps' => RegisterRequest::STEPS,
            'maxSkills' => RegisterRequest::MAX_SKILLS,
            'skillCategories' => SkillCategory::query()
                ->with(['skills' => fn (HasMany $query) => $query->where('is_active', true)])
                ->orderBy('sort_order')
                ->get()
                ->map(fn (SkillCategory $category): array => [
                    'id' => $category->id,
                    'name' => $category->name?->in(),
                    'skills' => $category->skills->map(fn (Skill $skill): array => [
                        'id' => $skill->id,
                        'name' => $skill->name?->in(),
                    ])->values()->all(),
                ])
                ->filter(fn (array $category): bool => $category['skills'] !== [])
                ->values()
                ->all(),
            'agreements' => array_map(fn (Agreement $agreement): array => [
                'key' => $agreement->value,
                'url' => route('legal.'.$agreement->documentKey()),
            ], Agreement::cases()),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Create the pending member, without signing them in, and show what happens next.
     */
    public function store(RegisterRequest $request, RegisterMember $register): RedirectResponse
    {
        $register->handle($request->validated());

        return to_route('register.complete');
    }
}
