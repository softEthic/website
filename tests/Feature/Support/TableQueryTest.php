<?php

use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

function memberTable(array $query): TableQuery
{
    return TableQuery::for(User::query(), Request::create('/admin/members', 'GET', $query))
        ->sortable(['name', 'created_at'], default: 'created_at', direction: 'desc')
        ->filter('role', ['member', 'admin'], fn (Builder $users, string $role) => $users->where('role', $role))
        ->searchable(['name', 'email']);
}

it('sorts by a whitelisted column in the requested direction', function () {
    User::factory()->create(['first_name' => 'Zoé', 'last_name' => 'A']);
    User::factory()->create(['first_name' => 'Ana', 'last_name' => 'B']);

    $names = memberTable(['sort' => 'name', 'direction' => 'asc'])->paginate()->pluck('name')->all();

    expect($names)->toBe(['Ana B', 'Zoé A']);
});

it('ignores unknown sort columns, directions, filter values and page sizes', function () {
    $table = memberTable(['sort' => 'password', 'direction' => 'sideways', 'role' => 'owner', 'per_page' => '1000', 'evil' => '1']);

    expect($table->state())->toBe([
        'sort' => 'created_at',
        'direction' => 'desc',
        'search' => null,
        'filters' => [],
        'perPage' => 25,
    ]);
    expect(fn () => $table->paginate())->not->toThrow(Throwable::class);
});

it('applies whitelisted filters', function () {
    User::factory()->admin()->create();
    User::factory()->count(2)->create();

    expect(memberTable(['role' => 'admin'])->paginate()->total())->toBe(1);
});

it('searches across columns without case', function () {
    User::factory()->create(['first_name' => 'Amélie', 'last_name' => 'Cormier', 'email' => 'amelie@example.org']);
    User::factory()->create(['first_name' => 'Noah', 'last_name' => 'Gallant', 'email' => 'noah_100%@example.org']);

    expect(memberTable(['search' => 'CORMIER'])->paginate()->pluck('last_name')->all())->toBe(['Cormier'])
        ->and(memberTable(['search' => 'noah_100%'])->paginate()->pluck('first_name')->all())->toBe(['Noah']);
});

it('keeps the table state in pagination links', function () {
    User::factory()->count(12)->create();

    $page = memberTable(['sort' => 'name', 'per_page' => '10', 'role' => 'member'])->paginate();

    expect($page->nextPageUrl())->toContain('sort=name')->toContain('role=member')->toContain('per_page=10')
        ->and($page->count())->toBe(10);
});
