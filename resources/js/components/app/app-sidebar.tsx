import { Link, usePage } from '@inertiajs/react';
import { NavUser } from '@/components/app/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuBadge,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarRail,
} from '@/components/ui/sidebar';
import { useTranslation } from '@/lib/i18n';
import { isActiveHref } from '@/lib/navigation';
import type { NavGroup } from '@/types';

type AppSidebarProps = {
    groups: NavGroup[];
    /** Where the logo links to (the portal's dashboard). */
    homeHref: string;
    /** Translation key for the portal name under the logo. */
    portalKey: string;
};

/**
 * Sidebar shared by the Member portal and the Admin console.
 */
export function AppSidebar({ groups, homeHref, portalKey }: AppSidebarProps) {
    const { t } = useTranslation();
    const { url, props } = usePage();

    return (
        <Sidebar collapsible="icon">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton
                            size="lg"
                            render={<Link href={homeHref} />}
                        >
                            <img
                                src="/images/ctm-logo.png"
                                alt={t('common.app_name')}
                                className="h-6 w-auto max-w-32 object-contain object-left group-data-[collapsible=icon]:hidden"
                            />
                            <span className="ml-auto truncate text-xs text-muted-foreground group-data-[collapsible=icon]:hidden">
                                {t(portalKey)}
                            </span>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>
            <SidebarContent>
                {groups.map((group, index) => (
                    <SidebarGroup key={group.titleKey ?? index}>
                        {group.titleKey && (
                            <SidebarGroupLabel>
                                {t(group.titleKey)}
                            </SidebarGroupLabel>
                        )}
                        <SidebarGroupContent>
                            <SidebarMenu>
                                {group.items.map((item) => (
                                    <SidebarMenuItem key={item.href}>
                                        <SidebarMenuButton
                                            isActive={isActiveHref(
                                                url,
                                                item.href,
                                            )}
                                            tooltip={t(item.titleKey)}
                                            render={<Link href={item.href} />}
                                        >
                                            <item.icon />
                                            <span>{t(item.titleKey)}</span>
                                        </SidebarMenuButton>
                                        {item.countKey &&
                                            (props.adminCounts?.[
                                                item.countKey
                                            ] ?? 0) > 0 && (
                                                <SidebarMenuBadge
                                                    aria-label={t(
                                                        'common.pending_count',
                                                        {
                                                            count:
                                                                props
                                                                    .adminCounts?.[
                                                                    item
                                                                        .countKey
                                                                ] ?? 0,
                                                        },
                                                    )}
                                                >
                                                    {
                                                        props.adminCounts?.[
                                                            item.countKey
                                                        ]
                                                    }
                                                </SidebarMenuBadge>
                                            )}
                                    </SidebarMenuItem>
                                ))}
                            </SidebarMenu>
                        </SidebarGroupContent>
                    </SidebarGroup>
                ))}
            </SidebarContent>
            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
            <SidebarRail />
        </Sidebar>
    );
}
