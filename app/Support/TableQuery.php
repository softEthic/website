<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * Sorting, filtering, search and pagination for admin tables (ADM-SHELL-02),
 * driven by the URL query so every table view can be bookmarked and shared:
 *
 *     ?sort=created_at&direction=desc&status=pending&search=amelie&page=2&per_page=25
 *
 * Only whitelisted sorts, filters and search columns are applied; anything
 * else in the query is ignored.
 *
 *     $members = TableQuery::for(User::query(), $request)
 *         ->sortable(['name', 'created_at'], default: 'created_at', direction: 'desc')
 *         ->filter('status', ['pending', 'active'], fn ($query, $status) => $query->where('account_status', $status))
 *         ->searchable(['name', 'email'])
 *         ->paginate();
 *
 *     return Inertia::render('admin/members', [
 *         'members' => MemberResource::collection($members),
 *         'table' => $table->state(),
 *     ]);
 *
 * @template TModel of Model
 */
class TableQuery
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public const int DEFAULT_PER_PAGE = 25;

    private const int SEARCH_MAX = 100;

    /**
     * @var list<string>
     */
    private array $sorts = [];

    private ?string $defaultSort = null;

    /**
     * @var 'asc'|'desc'
     */
    private string $defaultDirection = 'asc';

    /**
     * @var array<string, array{values: list<string>|null, apply: Closure(Builder<TModel>, string): mixed}>
     */
    private array $filters = [];

    /**
     * @var list<string>
     */
    private array $searchColumns = [];

    /**
     * @param  Builder<TModel>  $query
     */
    private function __construct(private readonly Builder $query, private readonly Request $request) {}

    /**
     * @template TFor of Model
     *
     * @param  Builder<TFor>  $query
     * @return self<TFor>
     */
    public static function for(Builder $query, Request $request): self
    {
        return new self($query, $request);
    }

    /**
     * Columns that may be sorted by, and the default sort.
     *
     * @param  list<string>  $columns
     * @param  'asc'|'desc'  $direction
     * @return $this
     */
    public function sortable(array $columns, ?string $default = null, string $direction = 'asc'): self
    {
        $this->sorts = $columns;
        $this->defaultSort = $default;
        $this->defaultDirection = $direction;

        return $this;
    }

    /**
     * A filter read from `?{name}=value`. With `$values`, anything else is ignored.
     *
     * @param  list<string>|null  $values
     * @param  Closure(Builder<TModel>, string): mixed  $apply
     * @return $this
     */
    public function filter(string $name, ?array $values, Closure $apply): self
    {
        $this->filters[$name] = ['values' => $values, 'apply' => $apply];

        return $this;
    }

    /**
     * Columns matched by `?search=` (case-insensitive, any column).
     *
     * @param  list<string>  $columns
     * @return $this
     */
    public function searchable(array $columns): self
    {
        $this->searchColumns = $columns;

        return $this;
    }

    /**
     * @return LengthAwarePaginator<int, TModel>
     */
    public function paginate(): LengthAwarePaginator
    {
        $query = clone $this->query;
        $state = $this->state();

        foreach ($state['filters'] as $name => $value) {
            ($this->filters[$name]['apply'])($query, $value);
        }

        if ($state['search'] !== null && $this->searchColumns !== []) {
            // `%` and `_` typed by the admin act as wildcards: escaping them isn't
            // portable (SQLite LIKE has no default escape character).
            $term = '%'.$state['search'].'%';

            $query->where(function (Builder $query) use ($term): void {
                foreach ($this->searchColumns as $column) {
                    $query->orWhereLike($column, $term);
                }
            });
        }

        if ($state['sort'] !== null) {
            $query->orderBy($state['sort'], $state['direction']);
        }

        $query->orderBy($query->getModel()->getQualifiedKeyName(), $state['direction']);

        return $query->paginate($state['perPage'])->appends(Arr::except($this->request->query(), 'page'));
    }

    /**
     * The table's state as applied, for the frontend: unknown or invalid
     * values from the URL are already dropped.
     *
     * @return array{sort: string|null, direction: 'asc'|'desc', search: string|null, filters: array<string, string>, perPage: int}
     */
    public function state(): array
    {
        $sort = $this->request->query('sort');
        $sort = is_string($sort) && in_array($sort, $this->sorts, true) ? $sort : $this->defaultSort;

        $direction = match ($this->request->query('direction')) {
            'asc' => 'asc',
            'desc' => 'desc',
            default => $this->defaultDirection,
        };

        $search = $this->request->query('search');
        $search = is_string($search) && trim($search) !== '' ? mb_substr(trim($search), 0, self::SEARCH_MAX) : null;

        $filters = [];

        foreach ($this->filters as $name => $filter) {
            $value = $this->request->query($name);

            if (is_string($value) && $value !== '' && ($filter['values'] === null || in_array($value, $filter['values'], true))) {
                $filters[$name] = $value;
            }
        }

        $perPage = (int) $this->request->query('per_page', (string) self::DEFAULT_PER_PAGE);

        return [
            'sort' => $sort,
            'direction' => $direction,
            'search' => $search,
            'filters' => $filters,
            'perPage' => in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : self::DEFAULT_PER_PAGE,
        ];
    }
}
