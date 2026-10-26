<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Records who did what in the admin console (plan §6):
 *
 *     Audit::record('cms.published', $document);
 *     Audit::record('member.suspended', $user, ['reason' => $reason]);
 *
 * The actor and IP address come from the current request.
 */
class Audit
{
    /**
     * @param  string  $action  `<area>.<past-tense verb>`, e.g. `cms.published`.
     * @param  array<string, mixed>|null  $changes  What changed, e.g. `['before' => …, 'after' => …]`.
     */
    public static function record(string $action, ?Model $subject = null, ?array $changes = null): AuditLog
    {
        return AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'changes' => $changes,
            'ip_address' => request()->ip(),
        ]);
    }
}
