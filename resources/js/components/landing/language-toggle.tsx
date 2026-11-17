
import { Link } from '@inertiajs/react';
import { useTranslation } from '@/lib/i18n';
import { update } from '@/routes/locale';

export function LanguageToggle() {
    const { t, locale, supportedLocales } = useTranslation();

    const nextLocale =
        supportedLocales.find((candidate) => candidate !== locale) ?? locale;

    return (
        <Link
            href={update(nextLocale)}
            as="button"
            preserveScroll
            className="
                rounded-full border border-ctm-navy/20
                px-4 py-2
                font-lato text-xs font-semibold
                text-ctm-navy
                transition-colors duration-200
                hover:bg-ctm-sky-soft
                focus-visible:outline-none
                focus-visible:ring-2
                focus-visible:ring-ctm-sky
                focus-visible:ring-offset-2
            "
            aria-label={t('common.language.label')}
        >
            {t(`common.language.${nextLocale}`)}
        </Link>
    );
}

