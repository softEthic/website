import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { AuthCard } from '@/components/auth/auth-card';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { logout } from '@/routes';
import verification from '@/routes/verification';

/**
 * Confirm your email (AUTH-PWD-03): a link was sent; resend it if needed.
 */
export default function VerifyEmail() {
    const { t } = useTranslation();
    const { status } = usePage().props;
    const [sending, setSending] = useState(false);

    return (
        <>
            <Head title={t('pages.auth.verify_email')} />
            <AuthCard
                title={t('pages.auth.verify_email')}
                description={t('pages.verify_email.description')}
                footer={
                    <Button
                        variant="link"
                        className="h-auto p-0"
                        onClick={() => router.post(logout.url())}
                    >
                        {t('common.actions.sign_out')}
                    </Button>
                }
            >
                {status === 'verification-link-sent' && (
                    <Alert>
                        <AlertDescription>
                            {t('pages.verify_email.sent')}
                        </AlertDescription>
                    </Alert>
                )}
                <Button
                    variant="outline"
                    disabled={sending}
                    onClick={() =>
                        router.post(
                            verification.send.url(),
                            {},
                            {
                                onStart: () => setSending(true),
                                onFinish: () => setSending(false),
                            },
                        )
                    }
                >
                    {sending && <Spinner data-icon="inline-start" />}
                    {t('pages.verify_email.resend')}
                </Button>
            </AuthCard>
        </>
    );
}
