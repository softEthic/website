import type { Icon } from '@tabler/icons-react';

export type NavItem = {
    /** Translation key for the label, e.g. `nav.member.hours`. */
    titleKey: string;
    href: string;
    icon: Icon;
    /** Task ID from docs/PROJECT_PLAN.md that builds this page. */
    task: string;
};

export type NavGroup = {
    titleKey?: string;
    items: NavItem[];
};
