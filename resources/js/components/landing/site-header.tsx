import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { IconLogin2, IconMenu2, IconX } from '@tabler/icons-react';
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

const focusStyles =
    'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ctm-sky focus-visible:ring-offset-2';

export function SiteHeader() {
    const { t } = useTranslation();
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const { url, props } = usePage();
    const user = props.auth.user;

    return (
        <header className="header-enter sticky top-0 z-50 w-full border-b border-ctm-navy/10 bg-white/85 backdrop-blur-xl">
            <div className="mx-auto flex min-h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                {/* Logo */}
                <Link
                    href={home()}
                    aria-label={t('common.app_name')}
                    className={cn(
                        'flex shrink-0 items-center rounded-sm',
                        focusStyles,
                    )}
                >
                    <img
                        src="/images/ctm-logo.png"
                        alt={t('common.app_name')}
                        className="h-10 w-auto object-contain"
                    />
                </Link>

                {/* Desktop navigation */}
                <nav
                    aria-label={t('common.navigation.main')}
                    className="hidden items-center gap-6 text-sm font-semibold text-ctm-navy lg:flex xl:gap-4"
                >
                    {navItems.map((item) => {
                        const active = isActiveHref(url, item.href);

                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                aria-current={active ? 'page' : undefined}
                                className={cn(
                                    `nav-enter nav-delay-${navItems.indexOf(item) + 1}`,
                                    'relative py-2 whitespace-nowrap transition-all duration-200 hover:-translate-y-0.5 hover:text-ctm-navy/70',
                                    focusStyles,
                                    active &&
                                        'font-bold text-ctm-navy after:absolute after:inset-x-0 after:-bottom-1 after:h-0.5 after:rounded-full after:bg-ctm-navy',
                                )}
                            >
                                {t(item.titleKey)}
                            </Link>
                        );
                    })}
                </nav>

                {/* Language and account actions */}
                <div className="flex shrink-0 items-center gap-2 sm:gap-4">
                    {/* Mobile menu button */}
                    {/* Mobile menu button */}

                    <button
                        type="button"
                        onClick={() => setIsMenuOpen(!isMenuOpen)}
                        aria-label={isMenuOpen ? 'Close menu' : 'Open menu'}
                        aria-expanded={isMenuOpen}
                        className={cn(
                            'inline-flex items-center justify-center rounded-md p-2 text-ctm-navy',
                            'hover:bg-ctm-sky-soft lg:hidden',
                            focusStyles,
                        )}
                    >
                        {isMenuOpen ? (
                            <IconX size={24} />
                        ) : (
                            <IconMenu2 size={24} />
                        )}
                    </button>

                    <LanguageToggle />

                    {user ? (
                        <Link
                            href={
                                user.role === 'admin'
                                    ? admin.dashboard()
                                    : member.dashboard()
                            }
                            className={cn(
                                'inline-flex items-center justify-center rounded-full whitespace-nowrap',
                                'bg-ctm-navy px-4 py-2.5 text-xs font-bold text-white shadow-sm',
                                'transition-colors duration-200 hover:bg-ctm-navy/85',
                                focusStyles,
                            )}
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
                            className={cn(
                                'inline-flex items-center justify-center gap-2 rounded-full whitespace-nowrap',
                                'bg-[#3B60EB] px-4 py-2.5 text-xs font-bold text-white shadow-sm',
                                'transition-colors duration-200 hover:bg-[#3155D8]',
                                focusStyles,
                            )}
                        >
                            <IconLogin2 aria-hidden="true" className="size-4" />
                            {t('common.actions.sign_in')}
                        </Link>
                    )}
                </div>
            </div>

            {/* Mobile navigation */}
            <nav
                aria-label={t('common.navigation.main')}
                className={cn(
                    'border-t border-ctm-navy/10 bg-white px-4 py-4 lg:hidden',
                    isMenuOpen ? 'block' : 'hidden',
                )}
            >
                <div className="flex flex-col gap-4">
                    {navItems.map((item) => {
                        const active = isActiveHref(url, item.href);

                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                onClick={() => setIsMenuOpen(false)}
                                aria-current={active ? 'page' : undefined}
                                className={cn(
                                    'text-sm font-semibold text-ctm-navy',
                                    'transition-colors hover:text-ctm-sky',
                                    focusStyles,
                                    active && 'font-bold text-ctm-sky',
                                )}
                            >
                                {t(item.titleKey)}
                            </Link>
                        );
                    })}
                </div>
            </nav>
        </header>
    );
}
