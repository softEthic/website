import type { NavGroup, NavItem } from '@/types';

/**
 * Whether a nav item matches the current URL. Section roots such as
 * `/member` only match exactly; other items also match their sub-pages.
 */
export function isActiveHref(currentUrl: string, href: string): boolean {
    const path = currentUrl.split('?')[0];

    if (path === href) {
        return true;
    }

    const isSectionRoot = href.split('/').filter(Boolean).length <= 1;

    return !isSectionRoot && path.startsWith(`${href}/`);
}

export function findActiveItem(
    groups: NavGroup[],
    currentUrl: string,
): NavItem | undefined {
    return groups
        .flatMap((group) => group.items)
        .find((item) => isActiveHref(currentUrl, item.href));
}
