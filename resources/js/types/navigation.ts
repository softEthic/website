import type { Icon } from '@tabler/icons-react';

export type NavItem = {
    /** Translation key for the label, e.g. `nav.member.hours`. */
    titleKey: string;
    href: string;
    icon: Icon;
    /** Task ID from docs/PROJECT_PLAN.md that builds this page. */
    task: string;
    /** Key of a count in the shared `adminCounts` prop, shown as a badge when above zero. */
    countKey?: keyof AdminCounts;
};

/**
 * Pending work shown as sidebar badges (ADM-SHELL-01), shared with admins only.
 * Hours and messages join when their data exists (DATA-HRS, DATA-MSG).
 */
export type AdminCounts = {
    verifications: number;
};

export type Breadcrumb = {
    label: string;
    href?: string;
};

export type NavGroup = {
    titleKey?: string;
    items: NavItem[];
};
