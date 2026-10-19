import { usePage } from '@inertiajs/react';

type Replacements = Record<string, string | number>;

function lookup(tree: unknown, key: string): unknown {
    return key
        .split('.')
        .reduce<unknown>(
            (node, segment) =>
                node && typeof node === 'object'
                    ? (node as Record<string, unknown>)[segment]
                    : undefined,
            tree,
        );
}

/**
 * Translate UI strings from the Laravel lang files (lang/{en,fr}/*.php).
 *
 * `t('nav.landing.home')` reads `lang/{locale}/nav.php` → `landing.home`.
 * Placeholders use Laravel's syntax: `t('common.footer.rights', { year: 2026 })`.
 * Missing keys render the key itself so they're easy to spot.
 */
export function useTranslation() {
    const { translations, locale, supportedLocales } = usePage().props;

    function t(key: string, replacements: Replacements = {}): string {
        const value = lookup(translations, key);

        if (typeof value !== 'string') {
            return key;
        }

        return Object.entries(replacements).reduce(
            (text, [name, replacement]) =>
                text.replaceAll(`:${name}`, String(replacement)),
            value,
        );
    }

    return { t, locale, supportedLocales };
}
