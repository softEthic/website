import type { ReactNode } from 'react';
import { AppShell } from '@/components/app/app-shell';
import { memberNav } from '@/components/member/nav';
import member from '@/routes/member';
import type { Breadcrumb } from '@/types';

/**
 * Layout for every page in `pages/member/` (shadcn).
 *
 * TODO(MBR-SHELL-01): finish the member shell (mobile polish, header actions).
 */
export default function MemberLayout({
    children,
    breadcrumbs = [],
}: {
    children: ReactNode;
    breadcrumbs?: Breadcrumb[];
}) {
    return (
        <AppShell
            groups={memberNav}
            homeHref={member.dashboard.url()}
            breadcrumbs={breadcrumbs}
            portalKey="common.portals.member"
        >
            {children}
        </AppShell>
    );
}
