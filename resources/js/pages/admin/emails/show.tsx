import { Head, Link, router, setLayoutProps } from '@inertiajs/react';
import { IconArrowLeft } from '@tabler/icons-react';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { useTranslation } from '@/lib/i18n';
import admin from '@/routes/admin';
import adminEmails from '@/routes/admin/emails';
import type { EmailPreviewItem } from '@/types';

type EmailPreviewProps = {
    email: EmailPreviewItem;
    emails: EmailPreviewItem[];
    previewLocale: string;
    previewUrl: string;
};

/**
 * One email as members get it (ADM-SET-05), in a frame, with a language
 * switch and the other emails one click away.
 */
export default function EmailPreview({
    email,
    emails,
    previewLocale,
    previewUrl,
}: EmailPreviewProps) {
    const { t, supportedLocales } = useTranslation();

    setLayoutProps({
        breadcrumbs: [
            { label: t('admin.emails.title'), href: admin.settings.url() },
            { label: email.name },
        ],
    });

    const open = (key: string, locale: string) =>
        router.get(
            adminEmails.show.url(key, { query: { locale } }),
            {},
            { preserveScroll: true },
        );

    return (
        <>
            <Head title={`${email.name} · ${t('admin.emails.title')}`} />
            <div className="flex flex-col gap-4">
                <Button
                    variant="ghost"
                    className="self-start"
                    render={<Link href={admin.settings.url()} />}
                >
                    <IconArrowLeft data-icon="inline-start" />
                    {t('admin.emails.back')}
                </Button>
                <div className="grid gap-4 lg:grid-cols-[16rem_minmax(0,1fr)]">
                    <nav
                        aria-label={t('admin.emails.title')}
                        className="flex flex-col gap-1"
                    >
                        {emails.map((item) => (
                            <Button
                                key={item.key}
                                variant={
                                    item.key === email.key
                                        ? 'secondary'
                                        : 'ghost'
                                }
                                className="h-auto justify-start py-2 text-left whitespace-normal"
                                aria-current={
                                    item.key === email.key ? 'page' : undefined
                                }
                                onClick={() => open(item.key, previewLocale)}
                            >
                                {item.name}
                            </Button>
                        ))}
                    </nav>
                    <Card>
                        <CardHeader>
                            <CardTitle>{email.name}</CardTitle>
                            <CardDescription>
                                {t('admin.emails.sent_when')}: {email.sentWhen}.{' '}
                                {t('admin.emails.sample_note')}
                            </CardDescription>
                            <CardAction>
                                <ToggleGroup
                                    variant="outline"
                                    size="sm"
                                    value={[previewLocale]}
                                    onValueChange={(value) =>
                                        value[0] && open(email.key, value[0])
                                    }
                                    aria-label={t('admin.emails.language')}
                                >
                                    {supportedLocales.map((locale) => (
                                        <ToggleGroupItem
                                            key={locale}
                                            value={locale}
                                        >
                                            {locale.toUpperCase()}
                                        </ToggleGroupItem>
                                    ))}
                                </ToggleGroup>
                            </CardAction>
                        </CardHeader>
                        <CardContent>
                            <iframe
                                key={previewUrl}
                                src={previewUrl}
                                title={t('admin.emails.frame_title')}
                                sandbox=""
                                className="h-[70vh] w-full rounded-lg border bg-white"
                            />
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}
