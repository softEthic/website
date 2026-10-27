import { usePage } from '@inertiajs/react';
import { IconCalendarEvent, IconMapPin } from '@tabler/icons-react';
import { useTranslation } from '@/lib/i18n';

/**
 * The weekly meetup from the CMS `site` global, where new members get
 * verified in person: day and time, place, and a map link when set.
 */
export function NextMeetup() {
    const { t } = useTranslation();
    const { meetup } = usePage().props.cms.site;

    if (!meetup.day) {
        return null;
    }

    const time = meetup.endTime
        ? `${meetup.startTime}–${meetup.endTime}`
        : meetup.startTime;

    return (
        <div className="flex flex-col gap-2 rounded-lg border bg-muted/50 p-4 text-sm">
            <div className="flex items-center gap-2 font-medium">
                <IconCalendarEvent className="size-4 shrink-0 text-muted-foreground" />
                {t('pages.account.meetup_when', {
                    day: t(`common.days.${meetup.day}`),
                    time,
                })}
            </div>
            <div className="flex items-start gap-2">
                <IconMapPin className="mt-0.5 size-4 shrink-0 text-muted-foreground" />
                <span>
                    {meetup.location}
                    {meetup.address && (
                        <>
                            <br />
                            <span className="text-muted-foreground">
                                {meetup.address}
                            </span>
                        </>
                    )}
                    {meetup.mapUrl && (
                        <>
                            <br />
                            <a
                                href={meetup.mapUrl}
                                target="_blank"
                                rel="noreferrer"
                                className="underline underline-offset-4"
                            >
                                {t('pages.account.map')}
                            </a>
                        </>
                    )}
                </span>
            </div>
        </div>
    );
}
