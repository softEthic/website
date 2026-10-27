import { Head } from '@inertiajs/react';
import {
    DataTable,
    useTable,
    type DataTableColumn,
} from '@/components/app/data-table';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { useTranslation } from '@/lib/i18n';
import admin from '@/routes/admin';
import type { Paginated, TableState } from '@/types';

type Member = {
    id: number;
    name: string;
    email: string;
    role: 'member' | 'admin';
    accountStatus: 'pending' | 'active' | 'suspended';
    verificationStatus: 'pending_verification' | 'verified_manual' | 'rejected';
    joinedAt: string | null;
    lastActiveAt: string | null;
};

type StatusFilter = 'all' | 'pending' | 'active' | 'suspended';

type MembersProps = {
    members: Paginated<Member>;
    table: TableState;
    statusCounts: Record<StatusFilter, number>;
};

const STATUS_FILTERS: StatusFilter[] = [
    'all',
    'pending',
    'active',
    'suspended',
];

function initials(name: string): string {
    return name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('');
}

/**
 * Members (ADM-MEM-01): every account with status, role and activity.
 * Skills, impact teams and availability columns come with their data.
 */
export default function Members({
    members,
    table: state,
    statusCounts,
}: MembersProps) {
    const { t, locale } = useTranslation();
    const table = useTable(admin.members.index.url(), state, [
        'members',
        'statusCounts',
    ]);
    const date = new Intl.DateTimeFormat(locale, { dateStyle: 'medium' });
    const status = (state.filters.status ?? 'all') as StatusFilter;

    const columns: DataTableColumn<Member>[] = [
        {
            key: 'name',
            header: t('admin.members.columns.member'),
            sortable: true,
            cell: (member) => (
                <div className="flex min-w-0 items-center gap-3">
                    <Avatar className="size-8">
                        <AvatarFallback>{initials(member.name)}</AvatarFallback>
                    </Avatar>
                    <div className="flex min-w-0 flex-col">
                        <span className="truncate font-medium">
                            {member.name}
                        </span>
                        <span className="truncate text-xs text-muted-foreground">
                            {member.email}
                        </span>
                    </div>
                </div>
            ),
        },
        {
            key: 'status',
            header: t('admin.members.columns.status'),
            cell: (member) => (
                <div className="flex flex-wrap gap-1">
                    {member.verificationStatus === 'verified_manual' ? (
                        <Badge
                            variant={
                                member.accountStatus === 'suspended'
                                    ? 'destructive'
                                    : 'secondary'
                            }
                        >
                            {t(
                                `admin.members.account_statuses.${member.accountStatus}`,
                            )}
                        </Badge>
                    ) : (
                        <Badge
                            variant={
                                member.verificationStatus === 'rejected'
                                    ? 'destructive'
                                    : 'outline'
                            }
                        >
                            {t(
                                `admin.members.verification_statuses.${member.verificationStatus}`,
                            )}
                        </Badge>
                    )}
                    {member.role === 'admin' && (
                        <Badge>{t('admin.members.roles.admin')}</Badge>
                    )}
                </div>
            ),
        },
        {
            key: 'created_at',
            header: t('admin.members.columns.joined'),
            sortable: true,
            className: 'hidden md:table-cell',
            cell: (member) =>
                member.joinedAt ? date.format(new Date(member.joinedAt)) : '—',
        },
        {
            key: 'last_active_at',
            header: t('admin.members.columns.last_active'),
            sortable: true,
            className: 'hidden lg:table-cell',
            cell: (member) =>
                member.lastActiveAt
                    ? date.format(new Date(member.lastActiveAt))
                    : t('admin.members.never'),
        },
    ];

    return (
        <>
            <Head title={t('nav.admin.members')} />
            <div className="flex flex-col gap-6">
                <div className="flex flex-col gap-1">
                    <h2 className="text-xl font-semibold">
                        {t('nav.admin.members')}
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        {t('admin.members.description')}
                    </p>
                </div>
                <DataTable
                    data={members}
                    columns={columns}
                    state={state}
                    table={table}
                    rowKey={(member) => member.id}
                    searchPlaceholder={t('admin.members.search')}
                    emptyMessage={t('admin.members.empty')}
                    toolbar={
                        <ToggleGroup
                            variant="outline"
                            size="sm"
                            value={[status]}
                            onValueChange={(value) => {
                                const next = (value[0] ??
                                    'all') as StatusFilter;

                                table.update({
                                    filters: {
                                        status: next === 'all' ? null : next,
                                    },
                                });
                            }}
                            aria-label={t('admin.members.columns.status')}
                        >
                            {STATUS_FILTERS.map((filter) => (
                                <ToggleGroupItem key={filter} value={filter}>
                                    {t(`admin.members.filters.${filter}`)}
                                    <Badge variant="secondary">
                                        {statusCounts[filter]}
                                    </Badge>
                                </ToggleGroupItem>
                            ))}
                        </ToggleGroup>
                    }
                />
            </div>
        </>
    );
}
