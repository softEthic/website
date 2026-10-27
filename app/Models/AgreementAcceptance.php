<?php

namespace App\Models;

use App\Enums\Agreement;
use Database\Factories\AgreementAcceptanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A member accepted one version of an agreement (D17). Kept per version, so
 * accepting a new version adds a row and the history stays.
 *
 * @property int $id
 * @property int $user_id
 * @property Agreement $agreement
 * @property string $version
 * @property Carbon $accepted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['agreement', 'version', 'accepted_at'])]
class AgreementAcceptance extends Model
{
    /** @use HasFactory<AgreementAcceptanceFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'agreement' => Agreement::class,
            'accepted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
