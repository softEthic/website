import { Head, Link } from '@inertiajs/react';
import { IconMail, IconPencil } from '@tabler/icons-react';
import type { ReactNode } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import adminEmails from '@/routes/admin/emails';
import type { EmailPreviewItem, SiteContent } from '@/types';

type SettingsProps = {
    emails: EmailPreviewItem[];
    site: {
        meetup: SiteContent['meetup'];
        contactEmail: string | null;
        hasSlackInvite: boolean;
        socials: number;
        publishedAt: string | null;
        publishedBy: string | null;
        hasDraftChanges: boolean;
    };
};

/**
 * Admin settings (ADM-SET). The site settings card (ADM-SET-01) shows the
 * published values and links to the CMS editor where they're changed.
 */
export default function Settings({ site, emails }: SettingsProps) {
    const { t, locale, supportedLocales } = useTranslation();
    const { meetup } = site;
    const time = meetup.endTime
        ? `${meetup.startTime}–${meetup.endTime}`
        : meetup.startTime;
    const notSet = (
        <span className="text-muted-foreground">
            {t('admin.settings.not_set')}
        </span>
    );

    const rows: [string, ReactNode][] = [
        [
            t('admin.settings.meetup'),
            meetup.day ? `${t(`common.days.${meetup.day}`)}, ${time}` : notSet,
        ],
        [t('admin.settings.location'), meetup.location || notSet],
        [t('admin.settings.contact_email'), site.contactEmail ?? notSet],
        [
            t('admin.settings.slack_invite'),
            site.hasSlackInvite ? t('admin.settings.configured') : notSet,
        ],
        [
            t('admin.settings.socials'),
            site.socials > 0
                ? t('admin.settings.socials_count', { count: site.socials })
                : notSet,
        ],
    ];

    return (
        <>
            <Head title={t('nav.admin.settings')} />
            <div className="flex flex-col gap-6">
                <h2 className="text-xl font-semibold">
                    {t('nav.admin.settings')}
                </h2>
                <Card className="max-w-2xl">
                    <CardHeader>
                        <CardTitle>{t('admin.settings.site_title')}</CardTitle>
                        <CardDescription>
                            {t('admin.settings.site_description')}
                        </CardDescription>
                        {site.hasDraftChanges && (
                            <CardAction>
                                <Badge>
                                    {t('admin.content.draft_changes')}
                                </Badge>
                            </CardAction>
                        )}
                    </CardHeader>
                    <CardContent>
                        <dl className="grid gap-x-6 gap-y-3 text-sm sm:grid-cols-[auto_1fr]">
                            {rows.map(([label, value]) => (
                                <div key={label} className="contents">
                                    <dt className="text-muted-foreground">
                                        {label}
                                    </dt>
                                    <dd className="font-medium">{value}</dd>
                                </div>
                            ))}
                        </dl>
                    </CardContent>
                    <CardFooter className="flex-wrap justify-between gap-3">
                        <span className="text-xs text-muted-foreground">
                            {site.publishedAt
                                ? t('admin.content.published_on', {
                                      date: new Intl.DateTimeFormat(locale, {
                                          dateStyle: 'medium',
                                      }).format(new Date(site.publishedAt)),
                                      name: site.publishedBy ?? '—',
                                  })
                                : t('admin.content.never_published')}
                        </span>
                        <Button
                            render={
                                <Link
                                    href={content.show.url({
                                        cmsDocument: 'site',
                                    })}
                                />
                            }
                        >
                            <IconPencil data-icon="inline-start" />
                            {t('admin.settings.edit_site')}
                        </Button>
                    </CardFooter>
                </Card>
                <Card className="max-w-2xl">
                    <CardHeader>
                        <CardTitle>{t('admin.emails.title')}</CardTitle>
                        <CardDescription>
                            {t('admin.emails.description')}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ul className="flex flex-col divide-y">
                            {emails.map((email) => (
                                <li
                                    key={email.key}
                                    className="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0"
                                >
                                    <div className="flex min-w-0 items-start gap-3">
                                        <IconMail className="mt-0.5 size-4 shrink-0 text-muted-foreground" />
                                        <div className="flex min-w-0 flex-col">
                                            <span className="text-sm font-medium">
                                                {email.name}
                                            </span>
                                            <span className="text-xs text-muted-foreground">
                                                {email.sentWhen}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="flex gap-1">
                                        {supportedLocales.map(
                                            (previewLocale) => (
                                                <Button
                                                    key={previewLocale}
                                                    variant="outline"
                                                    size="sm"
                                                    render={
                                                        <Link
                                                            href={adminEmails.show.url(
                                                                email.key,
                                                                {
                                                                    query: {
                                                                        locale: previewLocale,
                                                                    },
                                                                },
                                                            )}
                                                        />
                                                    }
                                                    aria-label={`${t('admin.emails.preview')}: ${email.name} (${previewLocale.toUpperCase()})`}
                                                >
                                                    {previewLocale.toUpperCase()}
                                                </Button>
                                            ),
                                        )}
                                    </div>
                                </li>
                            ))}
                        </ul>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
