import { Head, Link } from '@inertiajs/react';
import { IconCircleCheck } from '@tabler/icons-react';
import { AuthCard } from '@/components/auth/auth-card';
import { NextMeetup } from '@/components/auth/next-meetup';
import { Button } from '@/components/ui/button';
import { useTranslation } from '@/lib/i18n';
import events from '@/routes/events';

/**
 * After the Join Us form (AUTH-REG-05): what happens next.
 */
export default function RegisterComplete() {
    const { t } = useTranslation();
    const steps = ['step_meetup', 'step_verify', 'step_welcome'];

    return (
        <>
            <Head title={t('pages.auth.register_complete')} />
            <AuthCard
                title={t('pages.auth.register_complete')}
                description={t('pages.register.complete.description')}
            >
                <NextMeetup />
                <ol className="flex flex-col gap-3 text-sm">
                    {steps.map((step, index) => (
                        <li key={step} className="flex gap-3">
                            <span className="flex size-6 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium">
                                {index + 1}
                            </span>
                            <span>{t(`pages.register.complete.${step}`)}</span>
                        </li>
                    ))}
                </ol>
                <Button
                    variant="outline"
                    render={<Link href={events.index()} />}
                >
                    <IconCircleCheck data-icon="inline-start" />
                    {t('pages.register.complete.events')}
                </Button>
            </AuthCard>
        </>
    );
}
