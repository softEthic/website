import { Link, usePage } from '@inertiajs/react';
import { IconLogin2 } from '@tabler/icons-react';
import { LanguageToggle } from '@/components/landing/language-toggle';
import { useTranslation } from '@/lib/i18n';
import { isActiveHref } from '@/lib/navigation';
import { cn } from '@/lib/utils';
import { about, contact, home, login, volunteer } from '@/routes';
import admin from '@/routes/admin';
import events from '@/routes/events';
import member from '@/routes/member';
import projects from '@/routes/projects';

const navItems = [
    { titleKey: 'nav.landing.home', href: home.url() },
    { titleKey: 'nav.landing.about', href: about.url() },
    { titleKey: 'nav.landing.projects', href: projects.index.url() },
    { titleKey: 'nav.landing.events', href: events.index.url() },
    { titleKey: 'nav.landing.volunteer', href: volunteer.url() },
    { titleKey: 'nav.landing.contact', href: contact.url() },
];

/**
 * Global landing header.
 *
 * TODO(LND-SHELL-01): polish to Rui's design (logo sizing, sticky blur, spacing).
 * TODO(LND-SHELL-03): mobile menu (the nav is hidden below `md` for now).
 */
export function SiteHeader() {
    const { t } = useTranslation();
    const { url, props } = usePage();
    const user = props.auth.user;

    return (
        <header className="sticky top-0 z-50 w-full border-b border-blue-200/20 bg-white/80 backdrop-blur-md">
            <div className="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href={home()} className="flex items-center">
                    <img
                        src="/images/ctm-logo.png"
                        alt={t('common.app_name')}
                        className="h-9 w-auto"
                    />
                </Link>

                <nav className="hidden items-center gap-8 text-sm font-semibold text-slate-700 md:flex">
                    {navItems.map((item) => (
                        <Link
                            key={item.href}
                            href={item.href}
                            className={cn(
                                'transition hover:text-blue-700',
                                isActiveHref(url, item.href) && 'text-blue-700',
                            )}
                        >
                            {t(item.titleKey)}
                        </Link>
                    ))}
                </nav>

                <div className="flex items-center gap-4">
                    <LanguageToggle />
                    {user ? (
                        <Link
                            href={
                                user.role === 'admin'
                                    ? admin.dashboard()
                                    : member.dashboard()
                            }
                            className="rounded-full bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700"
                        >
                            {t(
                                user.role === 'admin'
                                    ? 'common.portals.admin'
                                    : 'common.portals.member',
                            )}
                        </Link>
                    ) : (
                        <Link
                            href={login()}
                            className="inline-flex items-center gap-1.5 rounded-full bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700"
                        >
                            <IconLogin2 className="size-4" />
                            {t('common.actions.sign_in')}
                        </Link>
                    )}
                </div>
            </div>
        </header>
    );
}
