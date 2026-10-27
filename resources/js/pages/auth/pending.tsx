import { Head, Link, usePage } from '@inertiajs/react';
import { IconId } from '@tabler/icons-react';
import { AuthCard } from '@/components/auth/auth-card';
import { ContactOrganizers } from '@/components/auth/contact-organizers';
import { NextMeetup } from '@/components/auth/next-meetup';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { useTranslation } from '@/lib/i18n';
import { login } from '@/routes';

/**
 * Shown when a pending account tries to sign in (AUTH-LOGIN-02): what to do
 * to get verified at the next meetup.
 */
export default function Pending() {
    const { t } = useTranslation();
    const { status } = usePage().props;

    return (
        <>
            <Head title={t('pages.auth.pending')} />
            <AuthCard
                title={t('pages.auth.pending')}
                description={t('pages.account.pending_description')}
                footer={
                    <span>
                        {t('pages.account.questions')} <ContactOrganizers />
                    </span>
                }
            >
                {status && (
                    <Alert>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}
                <NextMeetup />
                <Alert>
                    <IconId />
                    <AlertDescription>
                        {t('pages.account.bring_id')}
                    </AlertDescription>
                </Alert>
                <p className="text-sm text-muted-foreground">
                    {t('pages.account.after_verification')}{' '}
                    <Link
                        href={login()}
                        className="font-medium text-foreground underline-offset-4 hover:underline"
                    >
                        {t('pages.auth.login')}
                    </Link>
                </p>
            </AuthCard>
        </>
    );
}
