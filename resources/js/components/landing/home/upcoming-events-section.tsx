import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-07: replace this placeholder with the real section. Its content comes
// from the CMS `upcomingEvents` section of the `home` page (app/Cms/Pages/Home.php).
export function UpcomingEventsSection({
    content,
}: {
    content: HomeContent['upcomingEvents'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.upcoming_events"
            task="LND-HOME-07"
            content={content}
        />
    );
}
