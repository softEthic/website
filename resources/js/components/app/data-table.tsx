import { router } from '@inertiajs/react';
import {
    IconArrowDown,
    IconArrowUp,
    IconArrowsSort,
    IconSearch,
} from '@tabler/icons-react';
import type { ReactNode } from 'react';
import { useEffect, useRef, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Empty, EmptyDescription, EmptyHeader } from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationLink,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useTranslation } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { Paginated, TableState } from '@/types';

export type DataTableColumn<T> = {
    /** Sort key sent to the server (must be whitelisted in TableQuery). */
    key: string;
    header: string;
    sortable?: boolean;
    cell: (row: T) => ReactNode;
    /** Layout only, e.g. `hidden md:table-cell` to drop a column on phones. */
    className?: string;
};

const PER_PAGE_OPTIONS = [10, 25, 50, 100];

type TableChanges = Partial<{
    sort: string | null;
    direction: 'asc' | 'desc';
    search: string | null;
    filters: Record<string, string | null>;
    perPage: number;
    page: number;
}>;

/**
 * Change an admin table's URL state (sort, filters, search, page) and reload
 * only its props. Filters and search go back to page 1.
 */
export function useTable(url: string, state: TableState, only: string[]) {
    const [loading, setLoading] = useState(false);

    function update(changes: TableChanges) {
        const filters = { ...state.filters, ...changes.filters };
        const query: Record<string, string | number | undefined> = {
            sort:
                (changes.sort !== undefined ? changes.sort : state.sort) ??
                undefined,
            direction: changes.direction ?? state.direction,
            search:
                (changes.search !== undefined
                    ? changes.search
                    : state.search) ?? undefined,
            per_page: changes.perPage ?? state.perPage,
            page: changes.page,
        };

        for (const [name, value] of Object.entries(filters)) {
            query[name] = value ?? undefined;
        }

        router.get(
            url,
            Object.fromEntries(
                Object.entries(query).filter(
                    ([, value]) => value !== undefined && value !== '',
                ),
            ),
            {
                only: [...only, 'table'],
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );
    }

    return { update, loading };
}

type DataTableProps<T> = {
    data: Paginated<T>;
    columns: DataTableColumn<T>[];
    state: TableState;
    table: ReturnType<typeof useTable>;
    rowKey: (row: T) => string | number;
    /** Makes rows clickable (also add a link inside the row for keyboards). */
    onRowClick?: (row: T) => void;
    searchPlaceholder?: string;
    /** Filters shown next to the search box. */
    toolbar?: ReactNode;
    /** Enables row selection; rendered above the table while rows are selected. */
    bulkActions?: (rows: T[], clear: () => void) => ReactNode;
    emptyMessage: string;
};

/**
 * The admin data table (ADM-SHELL-02): shadcn Table with server-side sort,
 * search, filters and pagination kept in the URL (App\Support\TableQuery),
 * optional row selection for bulk actions, and empty and loading states.
 */
export function DataTable<T>({
    data,
    columns,
    state,
    table,
    rowKey,
    onRowClick,
    searchPlaceholder,
    toolbar,
    bulkActions,
    emptyMessage,
}: DataTableProps<T>) {
    const { t } = useTranslation();
    const [selected, setSelected] = useState<Set<string | number>>(new Set());
    const rows = data.data;
    const selectable = bulkActions !== undefined;
    const selectedRows = rows.filter((row) => selected.has(rowKey(row)));
    const allSelected = rows.length > 0 && selectedRows.length === rows.length;

    useEffect(() => setSelected(new Set()), [data]);

    function toggleSort(column: DataTableColumn<T>) {
        const isCurrent = state.sort === column.key;

        table.update({
            sort: column.key,
            direction: isCurrent && state.direction === 'asc' ? 'desc' : 'asc',
            page: 1,
        });
    }

    return (
        <div className="flex flex-col gap-4">
            <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <SearchInput
                    value={state.search ?? ''}
                    placeholder={searchPlaceholder ?? t('admin.table.search')}
                    onSearch={(search) =>
                        table.update({ search: search || null })
                    }
                />
                {toolbar && (
                    <div className="flex flex-wrap items-center gap-2">
                        {toolbar}
                    </div>
                )}
            </div>

            {selectable && selectedRows.length > 0 && (
                <div className="flex flex-wrap items-center gap-3 rounded-lg border bg-muted/50 px-3 py-2 text-sm">
                    <span>
                        {t('admin.table.selected', {
                            count: selectedRows.length,
                        })}
                    </span>
                    {bulkActions(selectedRows, () => setSelected(new Set()))}
                </div>
            )}

            <div
                aria-busy={table.loading}
                className={cn(
                    'overflow-hidden rounded-lg border transition-opacity',
                    table.loading && 'opacity-60',
                )}
            >
                <Table>
                    <TableHeader className="bg-muted">
                        <TableRow>
                            {selectable && (
                                <TableHead className="w-10">
                                    <Checkbox
                                        checked={allSelected}
                                        indeterminate={
                                            selectedRows.length > 0 &&
                                            !allSelected
                                        }
                                        onCheckedChange={(checked) =>
                                            setSelected(
                                                new Set(
                                                    checked
                                                        ? rows.map(rowKey)
                                                        : [],
                                                ),
                                            )
                                        }
                                        aria-label={t('admin.table.select_all')}
                                    />
                                </TableHead>
                            )}
                            {columns.map((column) => (
                                <TableHead
                                    key={column.key}
                                    className={column.className}
                                    aria-sort={
                                        state.sort === column.key
                                            ? state.direction === 'asc'
                                                ? 'ascending'
                                                : 'descending'
                                            : undefined
                                    }
                                >
                                    {column.sortable ? (
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            className="-ml-2"
                                            onClick={() => toggleSort(column)}
                                        >
                                            {column.header}
                                            {state.sort !== column.key ? (
                                                <IconArrowsSort data-icon="inline-end" />
                                            ) : state.direction === 'asc' ? (
                                                <IconArrowUp data-icon="inline-end" />
                                            ) : (
                                                <IconArrowDown data-icon="inline-end" />
                                            )}
                                        </Button>
                                    ) : (
                                        column.header
                                    )}
                                </TableHead>
                            ))}
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {rows.length === 0 ? (
                            <TableRow>
                                <TableCell
                                    colSpan={
                                        columns.length + (selectable ? 1 : 0)
                                    }
                                >
                                    <Empty>
                                        <EmptyHeader>
                                            <EmptyDescription>
                                                {emptyMessage}
                                            </EmptyDescription>
                                        </EmptyHeader>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                        ) : (
                            rows.map((row) => {
                                const key = rowKey(row);

                                return (
                                    <TableRow
                                        key={key}
                                        data-state={
                                            selected.has(key)
                                                ? 'selected'
                                                : undefined
                                        }
                                        className={cn(
                                            onRowClick && 'cursor-pointer',
                                        )}
                                        onClick={
                                            onRowClick
                                                ? () => onRowClick(row)
                                                : undefined
                                        }
                                    >
                                        {selectable && (
                                            <TableCell
                                                onClick={(event) =>
                                                    event.stopPropagation()
                                                }
                                            >
                                                <Checkbox
                                                    checked={selected.has(key)}
                                                    onCheckedChange={(
                                                        checked,
                                                    ) => {
                                                        const next = new Set(
                                                            selected,
                                                        );

                                                        if (checked) {
                                                            next.add(key);
                                                        } else {
                                                            next.delete(key);
                                                        }

                                                        setSelected(next);
                                                    }}
                                                    aria-label={t(
                                                        'admin.table.select_row',
                                                    )}
                                                />
                                            </TableCell>
                                        )}
                                        {columns.map((column) => (
                                            <TableCell
                                                key={column.key}
                                                className={column.className}
                                            >
                                                {column.cell(row)}
                                            </TableCell>
                                        ))}
                                    </TableRow>
                                );
                            })
                        )}
                    </TableBody>
                </Table>
            </div>

            <TablePagination data={data} state={state} table={table} />
        </div>
    );
}

function SearchInput({
    value,
    placeholder,
    onSearch,
}: {
    value: string;
    placeholder: string;
    onSearch: (search: string) => void;
}) {
    const [text, setText] = useState(value);
    const timer = useRef<ReturnType<typeof setTimeout> | null>(null);

    return (
        <div className="relative w-full sm:max-w-xs">
            <IconSearch className="pointer-events-none absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground" />
            <Input
                type="search"
                value={text}
                placeholder={placeholder}
                aria-label={placeholder}
                className="pl-8"
                onChange={(event) => {
                    const next = event.target.value;
                    setText(next);

                    if (timer.current) {
                        clearTimeout(timer.current);
                    }

                    timer.current = setTimeout(
                        () => onSearch(next.trim()),
                        300,
                    );
                }}
            />
        </div>
    );
}

/**
 * Page numbers around the current page, with ellipses for the gaps.
 */
function pageWindow(current: number, last: number): (number | 'gap')[] {
    const pages = new Set([1, last, current - 1, current, current + 1]);
    const sorted = [...pages]
        .filter((page) => page >= 1 && page <= last)
        .sort((a, b) => a - b);

    return sorted.flatMap((page, index) =>
        index > 0 && page - sorted[index - 1] > 1
            ? (['gap', page] as const)
            : [page],
    );
}

function TablePagination<T>({
    data,
    state,
    table,
}: {
    data: Paginated<T>;
    state: TableState;
    table: ReturnType<typeof useTable>;
}) {
    const { t } = useTranslation();
    const {
        current_page: current,
        last_page: last,
        from,
        to,
        total,
    } = data.meta;
    const go = (page: number) => (event: React.MouseEvent) => {
        event.preventDefault();
        table.update({ page });
    };

    return (
        <div className="flex flex-col items-center gap-3 text-sm text-muted-foreground sm:flex-row sm:justify-between">
            <span>
                {total === 0
                    ? t('admin.table.no_results')
                    : t('admin.table.showing', {
                          from: from ?? 0,
                          to: to ?? 0,
                          total,
                      })}
            </span>
            <div className="flex flex-wrap items-center justify-center gap-3">
                <div className="flex items-center gap-2">
                    <span>{t('admin.table.per_page')}</span>
                    <Select
                        items={PER_PAGE_OPTIONS.map((option) => ({
                            value: option,
                            label: String(option),
                        }))}
                        value={state.perPage}
                        onValueChange={(perPage) =>
                            perPage &&
                            table.update({ perPage: Number(perPage), page: 1 })
                        }
                    >
                        <SelectTrigger
                            size="sm"
                            aria-label={t('admin.table.per_page')}
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                {PER_PAGE_OPTIONS.map((option) => (
                                    <SelectItem key={option} value={option}>
                                        {option}
                                    </SelectItem>
                                ))}
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                {last > 1 && (
                    <Pagination className="mx-0 w-auto">
                        <PaginationContent>
                            <PaginationItem>
                                <PaginationPrevious
                                    href="#"
                                    text={t('admin.table.previous')}
                                    aria-label={t('admin.table.previous')}
                                    aria-disabled={current === 1}
                                    className={cn(
                                        current === 1 &&
                                            'pointer-events-none opacity-50',
                                    )}
                                    onClick={go(current - 1)}
                                />
                            </PaginationItem>
                            {pageWindow(current, last).map((page, index) =>
                                page === 'gap' ? (
                                    <PaginationItem key={`gap-${index}`}>
                                        <PaginationEllipsis />
                                    </PaginationItem>
                                ) : (
                                    <PaginationItem key={page}>
                                        <PaginationLink
                                            href="#"
                                            isActive={page === current}
                                            aria-label={t('admin.table.page', {
                                                page,
                                            })}
                                            onClick={go(page)}
                                        >
                                            {page}
                                        </PaginationLink>
                                    </PaginationItem>
                                ),
                            )}
                            <PaginationItem>
                                <PaginationNext
                                    href="#"
                                    text={t('admin.table.next')}
                                    aria-label={t('admin.table.next')}
                                    aria-disabled={current === last}
                                    className={cn(
                                        current === last &&
                                            'pointer-events-none opacity-50',
                                    )}
                                    onClick={go(current + 1)}
                                />
                            </PaginationItem>
                        </PaginationContent>
                    </Pagination>
                )}
            </div>
        </div>
    );
}
