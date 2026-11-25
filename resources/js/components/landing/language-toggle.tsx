import { Link } from '@inertiajs/react';
import { useTranslation } from '@/lib/i18n';
import { update } from '@/routes/locale';

/**
 * Pill button that switches between English and French (Rui's design).
 */
export function LanguageToggle() {
    const { t, locale, supportedLocales } = useTranslation();
    const nextLocale =
        supportedLocales.find((candidate) => candidate !== locale) ?? locale;

    return (
        <Link
            href={update(nextLocale)}
            as="button"
            preserveScroll
            className="rounded-full border border-blue-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-blue-50"
            aria-label={t('common.language.label')}
        >
            {t(`common.language.${nextLocale}`)}
        </Link>
    );
}
