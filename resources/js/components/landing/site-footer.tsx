import { Link } from '@inertiajs/react';
import {
    IconBrandFacebook,
    IconBrandGithub,
    IconBrandInstagram,
    IconBrandLinkedin,
    IconBrandSlack,
} from '@tabler/icons-react';
import { useTranslation } from '@/lib/i18n';
import { about, contact, volunteer } from '@/routes';
import events from '@/routes/events';
import legal from '@/routes/legal';
import projects from '@/routes/projects';

const links = [
    { titleKey: 'nav.landing.about', href: about.url() },
    { titleKey: 'nav.landing.projects', href: projects.index.url() },
    { titleKey: 'nav.landing.events', href: events.index.url() },
    { titleKey: 'nav.landing.volunteer', href: volunteer.url() },
    { titleKey: 'nav.landing.contact', href: contact.url() },
    {
        titleKey: 'nav.landing.code_of_conduct',
        href: legal.codeOfConduct.url(),
    },
    { titleKey: 'nav.landing.privacy', href: legal.privacy.url() },
];

// TODO(LND-SHELL-04): real social URLs (later from CMS settings, ADM-CMS-05).
const socials = [
    { label: 'Slack', href: '#', icon: IconBrandSlack },
    {
        label: 'GitHub',
        href: 'https://github.com/Civic-Tech-Moncton',
        icon: IconBrandGithub,
    },
    { label: 'Facebook', href: '#', icon: IconBrandFacebook },
    { label: 'LinkedIn', href: '#', icon: IconBrandLinkedin },
    { label: 'Instagram', href: '#', icon: IconBrandInstagram },
];

/**
 * Global landing footer.
 *
 * TODO(LND-SHELL-04): polish to Rui's design.
 */
export function SiteFooter() {
    const { t } = useTranslation();

    return (
        <footer className="border-t border-blue-300/30 bg-ctm-sky px-4 py-12 text-blue-950 sm:px-6 lg:px-8">
            <div className="mx-auto flex max-w-5xl flex-col items-center justify-between gap-6 border-b border-blue-900/10 pb-8 text-xs font-semibold md:flex-row">
                <div className="flex flex-wrap justify-center gap-6">
                    {links.map((link) => (
                        <Link
                            key={link.href}
                            href={link.href}
                            className="transition hover:text-blue-700"
                        >
                            {t(link.titleKey)}
                        </Link>
                    ))}
                </div>
                <div className="text-sm font-bold tracking-wide text-ctm-navy uppercase">
                    {t('common.app_name')}
                </div>
            </div>
            <div className="mx-auto flex max-w-5xl flex-col items-center justify-between gap-4 pt-8 text-[11px] font-medium text-blue-900/60 sm:flex-row">
                <p>
                    {t('common.footer.rights', {
                        year: new Date().getFullYear(),
                    })}
                </p>
                <div className="flex flex-wrap items-center justify-center gap-4">
                    {socials.map((social) => (
                        <a
                            key={social.label}
                            href={social.href}
                            aria-label={social.label}
                            className="transition hover:text-blue-800"
                        >
                            <social.icon className="size-5" />
                        </a>
                    ))}
                </div>
            </div>
        </footer>
    );
}
