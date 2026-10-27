/**
 * Shapes shared by admin tables (ADM-SHELL-02): a Laravel paginated
 * resource collection and the table state from App\Support\TableQuery.
 */

export type Paginated<T> = {
    data: T[];
    meta: {
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        total: number;
        per_page: number;
    };
};

export type TableState = {
    sort: string | null;
    direction: 'asc' | 'desc';
    search: string | null;
    filters: Record<string, string>;
    perPage: number;
};
