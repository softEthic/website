import { Head, Link, router, usePage } from '@inertiajs/react';
import { IconCircleCheck, IconId, IconMail } from '@tabler/icons-react';
import { useState } from 'react';
import { AuthCard } from '@/components/auth/auth-card';
import { ContactOrganizers } from '@/components/auth/contact-organizers';
import { NextMeetup } from '@/components/auth/next-meetup';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { login, logout } from '@/routes';
import verification from '@/routes/verification';

/**
 * The pending-verification screen (AUTH-LOGIN-02): what to do to get
 * verified at the next meetup. A signed-in pending member (D19) also sees
 * whether their email is confirmed, can resend the link, and can sign out.
 */
export default function Pending({
    emailConfirmed,
}: {
    emailConfirmed: boolean | null;
}) {
    const { t } = useTranslation();
    const { status } = usePage().props;
    const [sending, setSending] = useState(false);
    const signedIn = emailConfirmed !== null;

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
                        <AlertDescription>
                            {status === 'verification-link-sent'
                                ? t('pages.verify_email.sent')
                                : status}
                        </AlertDescription>
                    </Alert>
                )}
                {emailConfirmed === true && (
                    <Alert>
                        <IconCircleCheck />
                        <AlertDescription>
                            {t('pages.account.email_confirmed')}
                        </AlertDescription>
                    </Alert>
                )}
                {emailConfirmed === false && (
                    <Alert>
                        <IconMail />
                        <AlertDescription className="flex flex-col items-start gap-2">
                            {t('pages.account.email_unconfirmed')}
                            <Button
                                variant="outline"
                                size="sm"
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
                                {sending && (
                                    <Spinner data-icon="inline-start" />
                                )}
                                {t('pages.verify_email.resend')}
                            </Button>
                        </AlertDescription>
                    </Alert>
                )}
                <NextMeetup />
                <Alert>
                    <IconId />
                    <AlertDescription>
                        {t('pages.account.bring_id')}
                    </AlertDescription>
                </Alert>
                {signedIn ? (
                    <div className="flex flex-col items-start gap-2 text-sm text-muted-foreground">
                        <p>{t('pages.account.portal_after_verification')}</p>
                        <Button
                            variant="link"
                            className="h-auto p-0"
                            onClick={() => router.post(logout.url())}
                        >
                            {t('common.actions.sign_out')}
                        </Button>
                    </div>
                ) : (
                    <p className="text-sm text-muted-foreground">
                        {t('pages.account.after_verification')}{' '}
                        <Link
                            href={login()}
                            className="font-medium text-foreground underline-offset-4 hover:underline"
                        >
                            {t('pages.auth.login')}
                        </Link>
                    </p>
                )}
            </AuthCard>
        </>
    );
}
