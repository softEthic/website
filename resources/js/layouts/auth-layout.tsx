import { Link, router } from '@inertiajs/react';
import { IconArrowLeft } from '@tabler/icons-react';
import type { ReactNode } from 'react';
import { Button } from '@/components/ui/button';
import { useTranslation } from '@/lib/i18n';
import { home } from '@/routes';
import { update } from '@/routes/locale';

/**
 * Layout for every page in `pages/auth/` (shadcn): centered column with the
 * logo, a way back to the website and a language switch.
 */
export default function AuthLayout({ children }: { children: ReactNode }) {
    const { t, locale, supportedLocales } = useTranslation();
    const nextLocale =
        supportedLocales.find((candidate) => candidate !== locale) ?? locale;

    return (
        <div className="flex min-h-svh flex-col bg-muted">
            <header className="flex items-center justify-between p-4">
                <Button
                    variant="ghost"
                    size="sm"
                    render={<Link href={home()} />}
                >
                    <IconArrowLeft data-icon="inline-start" />
                    {t('common.actions.back_home')}
                </Button>
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() =>
                        router.post(
                            update.url(nextLocale),
                            {},
                            { preserveScroll: true },
                        )
                    }
                >
                    {t(`common.language.${nextLocale}`)}
                </Button>
            </header>
            <main className="flex flex-1 flex-col items-center justify-center gap-6 p-6 md:p-10">
                <Link href={home()}>
                    <img
                        src="/images/ctm-logo.png"
                        alt={t('common.app_name')}
                        className="h-10 w-auto"
                    />
                </Link>
                <div className="w-full max-w-md">{children}</div>
            </main>
        </div>
    );
}
