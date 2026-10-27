<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Members (ADM-MEM). The table is the first user of the shared admin data
 * table (ADM-SHELL-02); skills, impact teams and availability columns come
 * with their data (ADM-MEM-01).
 */
class MemberController extends Controller
{
    /**
     * Quick filters: `?status=…`.
     *
     * @var list<string>
     */
    public const array STATUSES = ['pending', 'active', 'suspended'];

    public function index(Request $request): Response
    {
        $table = TableQuery::for(User::query(), $request)
            ->sortable(['name', 'created_at', 'last_active_at'], default: 'created_at', direction: 'desc')
            ->filter('status', self::STATUSES, fn (Builder $query, string $status) => $this->whereStatus($query, $status))
            ->searchable(['name', 'email']);

        return Inertia::render('admin/members/index', [
            'members' => MemberResource::collection($table->paginate()),
            'table' => $table->state(),
            'statusCounts' => [
                'all' => User::query()->count(),
                ...array_combine(self::STATUSES, array_map(
                    fn (string $status): int => $this->whereStatus(User::query(), $status)->count(),
                    self::STATUSES,
                )),
            ],
        ]);
    }

    /**
     * Pending means waiting for verification; active and suspended follow the account status.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    private function whereStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'pending' => $query->where('verification_status', VerificationStatus::PendingVerification),
            'suspended' => $query->where('account_status', AccountStatus::Suspended),
            default => $query->where('account_status', AccountStatus::Active),
        };
    }
}
