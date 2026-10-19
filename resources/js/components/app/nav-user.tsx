import { Link, router, usePage } from '@inertiajs/react';
import {
    IconArrowLeft,
    IconLanguage,
    IconLayoutDashboard,
    IconLogout,
    IconSelector,
    IconShieldCheck,
} from '@tabler/icons-react';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuRadioGroup,
    DropdownMenuRadioItem,
    DropdownMenuSeparator,
    DropdownMenuSub,
    DropdownMenuSubContent,
    DropdownMenuSubTrigger,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useTranslation } from '@/lib/i18n';
import { home, logout } from '@/routes';
import admin from '@/routes/admin';
import { update } from '@/routes/locale';
import member from '@/routes/member';

function initials(name: string): string {
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('');
}

/**
 * Signed-in user menu at the bottom of the Member and Admin sidebars.
 */
export function NavUser() {
    const { t, locale, supportedLocales } = useTranslation();
    const user = usePage().props.auth.user;

    if (!user) {
        return null;
    }

    return (
        <SidebarMenu>
            <SidebarMenuItem>
                <DropdownMenu>
                    <DropdownMenuTrigger
                        render={<SidebarMenuButton size="lg" />}
                    >
                        <Avatar className="size-8 rounded-lg">
                            <AvatarFallback className="rounded-lg">
                                {initials(user.name)}
                            </AvatarFallback>
                        </Avatar>
                        <div className="grid flex-1 text-left text-sm leading-tight">
                            <span className="truncate font-medium">
                                {user.name}
                            </span>
                            <span className="truncate text-xs text-muted-foreground">
                                {user.email}
                            </span>
                        </div>
                        <IconSelector className="ml-auto" />
                    </DropdownMenuTrigger>
                    <DropdownMenuContent side="top" align="start">
                        <DropdownMenuGroup>
                            <DropdownMenuLabel>{user.name}</DropdownMenuLabel>
                        </DropdownMenuGroup>
                        <DropdownMenuSeparator />
                        <DropdownMenuGroup>
                            <DropdownMenuItem
                                render={<Link href={member.dashboard()} />}
                            >
                                <IconLayoutDashboard />
                                {t('common.portals.member')}
                            </DropdownMenuItem>
                            {user.role === 'admin' && (
                                <DropdownMenuItem
                                    render={<Link href={admin.dashboard()} />}
                                >
                                    <IconShieldCheck />
                                    {t('common.portals.admin')}
                                </DropdownMenuItem>
                            )}
                            <DropdownMenuItem render={<Link href={home()} />}>
                                <IconArrowLeft />
                                {t('common.actions.back_home')}
                            </DropdownMenuItem>
                        </DropdownMenuGroup>
                        <DropdownMenuSeparator />
                        <DropdownMenuGroup>
                            <DropdownMenuSub>
                                <DropdownMenuSubTrigger>
                                    <IconLanguage />
                                    {t('common.language.label')}
                                </DropdownMenuSubTrigger>
                                <DropdownMenuSubContent>
                                    <DropdownMenuRadioGroup
                                        value={locale}
                                        onValueChange={(value: string) =>
                                            router.post(
                                                update.url(value),
                                                {},
                                                { preserveScroll: true },
                                            )
                                        }
                                    >
                                        {supportedLocales.map((option) => (
                                            <DropdownMenuRadioItem
                                                key={option}
                                                value={option}
                                            >
                                                {t(`common.language.${option}`)}
                                            </DropdownMenuRadioItem>
                                        ))}
                                    </DropdownMenuRadioGroup>
                                </DropdownMenuSubContent>
                            </DropdownMenuSub>
                        </DropdownMenuGroup>
                        <DropdownMenuSeparator />
                        <DropdownMenuGroup>
                            <DropdownMenuItem
                                onClick={() => router.post(logout.url())}
                            >
                                <IconLogout />
                                {t('common.actions.sign_out')}
                            </DropdownMenuItem>
                        </DropdownMenuGroup>
                    </DropdownMenuContent>
                </DropdownMenu>
            </SidebarMenuItem>
        </SidebarMenu>
    );
}
