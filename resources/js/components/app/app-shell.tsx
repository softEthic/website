import { usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { AppSidebar } from '@/components/app/app-sidebar';
import { Separator } from '@/components/ui/separator';
import {
    SidebarInset,
    SidebarProvider,
    SidebarTrigger,
} from '@/components/ui/sidebar';
import { TooltipProvider } from '@/components/ui/tooltip';
import { useTranslation } from '@/lib/i18n';
import { findActiveItem } from '@/lib/navigation';
import type { NavGroup } from '@/types';

type AppShellProps = {
    groups: NavGroup[];
    homeHref: string;
    portalKey: string;
    children: ReactNode;
};

/**
 * Sidebar + header frame used by the Member and Admin layouts.
 */
export function AppShell({
    groups,
    homeHref,
    portalKey,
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
                        <h1 className="truncate text-sm font-medium">
                            {activeItem ? t(activeItem.titleKey) : t(portalKey)}
                        </h1>
                    </header>
                    <div className="flex flex-1 flex-col gap-4 p-4 md:p-6">
                        {children}
                    </div>
                </SidebarInset>
            </SidebarProvider>
        </TooltipProvider>
    );
}
