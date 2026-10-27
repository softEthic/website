<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * A CTM member or organizer (DATA-USER-01).
 *
 * - `name` is kept as "First Last" from `first_name`/`last_name`, so code and
 *   notifications that use `name` keep working.
 * - Role, statuses, verification and activity fields are not mass assignable:
 *   change them on purpose (`forceFill`) in the action that owns the rule.
 * - Phone, address and rejection reason are hidden from arrays and JSON so
 *   they never reach member-facing pages by accident; admin screens that
 *   need them call `makeVisible()`.
 *
 * @property int $id
 * @property string $name
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property Role $role
 * @property string|null $phone
 * @property string|null $address
 * @property AccountStatus $account_status
 * @property VerificationStatus $verification_status
 * @property Carbon|null $verified_at
 * @property int|null $verified_by
 * @property string|null $rejection_reason
 * @property string|null $locale
 * @property string|null $avatar_path
 * @property string|null $bio
 * @property string|null $linkedin_url
 * @property string|null $portfolio_url
 * @property bool $is_listed_in_roster
 * @property Carbon|null $slack_invited_at
 * @property Carbon|null $last_active_at
 * @property array<string, mixed>|null $notification_preferences
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name', 'first_name', 'last_name', 'email', 'password', 'phone', 'address', 'locale',
    'bio', 'linkedin_url', 'portfolio_url', 'is_listed_in_roster', 'notification_preferences',
])]
#[Hidden(['password', 'remember_token', 'phone', 'address', 'rejection_reason'])]
class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'account_status' => AccountStatus::class,
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
            'is_listed_in_roster' => 'boolean',
            'slack_invited_at' => 'datetime',
            'last_active_at' => 'datetime',
            'notification_preferences' => 'array',
        ];
    }

    /**
     * Keep `name` in sync with the first and last name.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty(['first_name', 'last_name']) && ($user->first_name !== null || $user->last_name !== null)) {
                $user->name = trim("{$user->first_name} {$user->last_name}");
            }
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /**
     * Verified and not suspended: allowed in the member portal.
     */
    public function isActive(): bool
    {
        return $this->account_status === AccountStatus::Active;
    }

    /**
     * Language for emails and notifications (falls back to the site default).
     */
    public function preferredLocale(): string
    {
        /** @var list<string> $supported */
        $supported = config('app.supported_locales', []);

        return in_array($this->locale, $supported, true)
            ? (string) $this->locale
            : (string) config('app.fallback_locale');
    }

    /**
     * Branded, queued and translated (PLT-APP-10).
     *
     * @param  string  $token
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Branded, queued and translated (PLT-APP-10).
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification);
    }

    /**
     * Only active members.
     *
     * @param  Builder<User>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('account_status', AccountStatus::Active);
    }

    /**
     * The organizer who verified this member in person.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Answers to the Join Us form (admin-only).
     *
     * @return HasOne<VolunteerApplication, $this>
     */
    public function volunteerApplication(): HasOne
    {
        return $this->hasOne(VolunteerApplication::class);
    }

    /**
     * Every version of every agreement the member accepted.
     *
     * @return HasMany<AgreementAcceptance, $this>
     */
    public function agreementAcceptances(): HasMany
    {
        return $this->hasMany(AgreementAcceptance::class);
    }

    /**
     * All of the member's skills, including hidden ones (only for the member and admins).
     *
     * @return HasMany<UserSkill, $this>
     */
    public function skills(): HasMany
    {
        return $this->hasMany(UserSkill::class);
    }

    /**
     * Skills the member chose to show. Use this for every roster or profile
     * payload, so hidden skills never leave the server (DATA-SKILL-02).
     *
     * @return HasMany<UserSkill, $this>
     */
    public function publicSkills(): HasMany
    {
        return $this->skills()->where('is_public', true);
    }
}
