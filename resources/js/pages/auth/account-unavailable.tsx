import { Head, Link } from '@inertiajs/react';
import { AuthCard } from '@/components/auth/auth-card';
import { ContactOrganizers } from '@/components/auth/contact-organizers';
import { useTranslation } from '@/lib/i18n';
import { home } from '@/routes';

/**
 * Shown when a suspended or rejected account tries to sign in
 * (AUTH-LOGIN-03). It never shows the internal reason.
 */
export default function AccountUnavailable() {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('pages.auth.unavailable')} />
            <AuthCard
                title={t('pages.auth.unavailable')}
                description={t('pages.account.unavailable_description')}
                footer={
                    <Link
                        href={home()}
                        className="underline-offset-4 hover:underline"
                    >
                        {t('common.actions.back_home')}
                    </Link>
                }
            >
                <p className="text-sm">
                    {t('pages.account.unavailable_help')} <ContactOrganizers />
                </p>
            </AuthCard>
        </>
    );
}
