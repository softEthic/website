import type { ReactNode } from 'react';
import { adminNav } from '@/components/admin/nav';
import { AppShell } from '@/components/app/app-shell';
import admin from '@/routes/admin';

/**
 * Layout for every page in `pages/admin/` (shadcn).
 *
 * TODO(ADM-SHELL-01): pending-count badges, breadcrumbs, dark mode toggle.
 */
export default function AdminLayout({ children }: { children: ReactNode }) {
    return (
        <AppShell
            groups={adminNav}
            homeHref={admin.dashboard.url()}
            portalKey="common.portals.admin"
        >
            {children}
        </AppShell>
    );
}
