import { Link, usePage } from '@inertiajs/react';
import { Fragment, type ReactNode } from 'react';
import { AppSidebar } from '@/components/app/app-sidebar';
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/components/ui/breadcrumb';
import { Separator } from '@/components/ui/separator';
import {
    SidebarInset,
    SidebarProvider,
    SidebarTrigger,
} from '@/components/ui/sidebar';
import { TooltipProvider } from '@/components/ui/tooltip';
import { useTranslation } from '@/lib/i18n';
import { findActiveItem } from '@/lib/navigation';
import type { Breadcrumb as Crumb, NavGroup } from '@/types';

type AppShellProps = {
    groups: NavGroup[];
    homeHref: string;
    portalKey: string;
    /** Crumbs after the active nav item, from the page's setLayoutProps(). */
    breadcrumbs?: Crumb[];
    children: ReactNode;
};

/**
 * Sidebar + header frame used by the Member and Admin layouts.
 */
export function AppShell({
    groups,
    homeHref,
    portalKey,
    breadcrumbs = [],
    children,
}: AppShellProps) {
    const { t } = useTranslation();
    const { url, props } = usePage();
    const activeItem = findActiveItem(groups, url);

    return (
        <TooltipProvider>
            <SidebarProvider defaultOpen={props.sidebarOpen}>
                <AppSidebar
                    groups={groups}
                    homeHref={homeHref}
                    portalKey={portalKey}
                />
                <SidebarInset>
                    <header className="flex h-14 shrink-0 items-center gap-2 border-b px-4">
                        <SidebarTrigger
                            className="-ml-1"
                            aria-label={t('common.actions.toggle_sidebar')}
                        />
                        <Separator
                            orientation="vertical"
                            className="mr-2 data-vertical:h-4 data-vertical:self-auto"
                        />
                        <Breadcrumb className="min-w-0">
                            <BreadcrumbList className="flex-nowrap">
                                <BreadcrumbItem className="min-w-0">
                                    {breadcrumbs.length > 0 && activeItem ? (
                                        <BreadcrumbLink
                                            className="truncate"
                                            render={
                                                <Link href={activeItem.href} />
                                            }
                                        >
                                            {t(activeItem.titleKey)}
                                        </BreadcrumbLink>
                                    ) : (
                                        <BreadcrumbPage className="truncate font-medium">
                                            {activeItem
                                                ? t(activeItem.titleKey)
                                                : t(portalKey)}
                                        </BreadcrumbPage>
                                    )}
                                </BreadcrumbItem>
                                {breadcrumbs.map((crumb, index) => (
                                    <Fragment key={`${crumb.label}-${index}`}>
                                        <BreadcrumbSeparator />
                                        <BreadcrumbItem className="min-w-0">
                                            {crumb.href &&
                                            index < breadcrumbs.length - 1 ? (
                                                <BreadcrumbLink
                                                    className="truncate"
                                                    render={
                                                        <Link
                                                            href={crumb.href}
                                                        />
                                                    }
                                                >
                                                    {crumb.label}
                                                </BreadcrumbLink>
                                            ) : (
                                                <BreadcrumbPage className="truncate font-medium">
                                                    {crumb.label}
                                                </BreadcrumbPage>
                                            )}
                                        </BreadcrumbItem>
                                    </Fragment>
                                ))}
                            </BreadcrumbList>
                        </Breadcrumb>
                    </header>
                    <div className="flex flex-1 flex-col gap-4 p-4 md:p-6">
                        {children}
                    </div>
                </SidebarInset>
            </SidebarProvider>
        </TooltipProvider>
    );
}
