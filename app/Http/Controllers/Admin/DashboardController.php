<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The admin dashboard (ADM-DASH). KPI cards (ADM-DASH-01) show real numbers
 * only; cards for projects and events come with their data (#32, #34).
 */
class DashboardController extends Controller
{
    /**
     * Days that count as "this month" for active users and new members.
     */
    public const int MONTH_DAYS = 30;

    public function __invoke(): Response
    {
        return Inertia::render('admin/dashboard', [
            'stats' => Inertia::defer(fn (): array => $this->stats()),
        ]);
    }

    /**
     * @return array{members: array{total: int, active: int, newThisMonth: int}, pendingVerifications: array{total: int, oldestWaitingDays: int|null}, monthlyActiveUsers: array{total: int, activeMembers: int}}
     */
    private function stats(): array
    {
        $monthAgo = now()->subDays(self::MONTH_DAYS);
        $members = User::query()->where('verification_status', '!=', VerificationStatus::Rejected);
        $active = User::query()->active();
        $pending = User::query()->where('verification_status', VerificationStatus::PendingVerification);
        $oldestPending = (clone $pending)->min('created_at');

        return [
            'members' => [
                'total' => (clone $members)->count(),
                'active' => (clone $active)->count(),
                'newThisMonth' => (clone $members)->where('created_at', '>=', $monthAgo)->count(),
            ],
            'pendingVerifications' => [
                'total' => (clone $pending)->count(),
                'oldestWaitingDays' => $oldestPending === null ? null : (int) now()->diffInDays($oldestPending, absolute: true),
            ],
            'monthlyActiveUsers' => [
                'total' => (clone $active)->where('last_active_at', '>=', $monthAgo)->count(),
                'activeMembers' => (clone $active)->count(),
            ],
        ];
    }
}
