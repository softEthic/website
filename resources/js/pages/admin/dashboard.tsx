import { Deferred, Head, Link } from '@inertiajs/react';
import { IconArrowRight } from '@tabler/icons-react';
import type { ReactNode } from 'react';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import { useTranslation } from '@/lib/i18n';
import admin from '@/routes/admin';

type DashboardStats = {
    members: { total: number; active: number; newThisMonth: number };
    pendingVerifications: { total: number; oldestWaitingDays: number | null };
    monthlyActiveUsers: { total: number; activeMembers: number };
};

/**
 * The admin dashboard (ADM-DASH). KPI cards (ADM-DASH-01) load after the
 * page, and show real numbers only.
 */
export default function Dashboard({ stats }: { stats?: DashboardStats }) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('admin.dashboard.title')} />
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <Deferred data="stats" fallback={<StatCardsSkeleton />}>
                    {stats && <StatCards stats={stats} />}
                </Deferred>
            </div>
        </>
    );
}

function StatCards({ stats }: { stats: DashboardStats }) {
    const { t, locale } = useTranslation();
    const number = new Intl.NumberFormat(locale);
    const { members, pendingVerifications, monthlyActiveUsers } = stats;
    const mauPercent =
        monthlyActiveUsers.activeMembers === 0
            ? 0
            : Math.round(
                  (monthlyActiveUsers.total /
                      monthlyActiveUsers.activeMembers) *
                      100,
              );

    return (
        <>
            <StatCard
                label={t('admin.dashboard.members')}
                value={number.format(members.total)}
                footer={t('admin.dashboard.members_footer', {
                    active: number.format(members.active),
                    new: number.format(members.newThisMonth),
                })}
            />
            <StatCard
                label={t('admin.dashboard.pending')}
                value={number.format(pendingVerifications.total)}
                footer={
                    pendingVerifications.oldestWaitingDays === null
                        ? t('admin.dashboard.pending_none')
                        : t('admin.dashboard.pending_footer', {
                              days: pendingVerifications.oldestWaitingDays,
                          })
                }
                action={
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        render={<Link href={admin.verifications.index.url()} />}
                        aria-label={t('admin.dashboard.pending_link')}
                    >
                        <IconArrowRight />
                    </Button>
                }
            />
            <StatCard
                label={t('admin.dashboard.mau')}
                value={number.format(monthlyActiveUsers.total)}
                footer={
                    monthlyActiveUsers.activeMembers === 0
                        ? t('admin.dashboard.mau_empty')
                        : t('admin.dashboard.mau_footer', {
                              percent: mauPercent,
                              total: number.format(
                                  monthlyActiveUsers.activeMembers,
                              ),
                          })
                }
            />
        </>
    );
}

function StatCard({
    label,
    value,
    footer,
    action,
}: {
    label: string;
    value: string;
    footer: string;
    action?: ReactNode;
}) {
    return (
        <Card>
            <CardHeader>
                <CardDescription>{label}</CardDescription>
                <CardTitle className="text-3xl font-semibold tabular-nums">
                    {value}
                </CardTitle>
                {action && <CardAction>{action}</CardAction>}
            </CardHeader>
            <CardFooter className="text-sm text-muted-foreground">
                {footer}
            </CardFooter>
        </Card>
    );
}

function StatCardsSkeleton() {
    return (
        <>
            {Array.from({ length: 3 }, (_, index) => (
                <Skeleton key={index} className="h-36 rounded-xl" />
            ))}
        </>
    );
}
