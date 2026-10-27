<?php

namespace App\Models;

use App\Actions\AddUserSkill;
use App\Enums\SkillProficiency;
use Database\Factories\UserSkillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A skill on a member's profile (DATA-SKILL-01). Add them with
 * {@see AddUserSkill}, which enforces the 12-skill limit.
 *
 * @property int $id
 * @property int $user_id
 * @property int $skill_id
 * @property SkillProficiency|null $proficiency
 * @property list<string>|null $tools
 * @property bool $is_public
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['skill_id', 'proficiency', 'tools', 'is_public'])]
class UserSkill extends Model
{
    /** @use HasFactory<UserSkillFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'proficiency' => SkillProficiency::class,
            'tools' => 'array',
            'is_public' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Skill, $this>
     */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }
}
