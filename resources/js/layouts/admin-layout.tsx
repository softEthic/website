import type { ReactNode } from 'react';
import { adminNav } from '@/components/admin/nav';
import { AppShell } from '@/components/app/app-shell';
import admin from '@/routes/admin';
import type { Breadcrumb } from '@/types';

/**
 * Layout for every page in `pages/admin/` (shadcn).
 *
 * Pages add breadcrumbs after the active nav item with
 * `setLayoutProps({ breadcrumbs: [...] })`.
 *
 * TODO(PLT-APP-16): dark mode toggle.
 */
export default function AdminLayout({
    children,
    breadcrumbs = [],
}: {
    children: ReactNode;
    breadcrumbs?: Breadcrumb[];
}) {
    return (
        <AppShell
            groups={adminNav}
            homeHref={admin.dashboard.url()}
            breadcrumbs={breadcrumbs}
            portalKey="common.portals.admin"
        >
            {children}
        </AppShell>
    );
}
