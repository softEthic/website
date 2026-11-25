import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-02: replace this placeholder with the real section. Its content comes
// from the CMS `volunteerCta` section of the `home` page (app/Cms/Pages/Home.php).
export function VolunteerCtaSection({
    content,
}: {
    content: HomeContent['volunteerCta'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.volunteer_cta"
            task="LND-HOME-02"
            content={content}
        />
    );
}
