import { LandingPlaceholder } from '@/components/landing/landing-placeholder';
import type { VolunteerContent } from '@/types/cms.generated';

/**
 * LND-VOL: content comes from the CMS `volunteer` page (app/Cms/Pages/Volunteer.php).
 */
export default function Volunteer({ content }: { content: VolunteerContent }) {
    return (
        <LandingPlaceholder
            titleKey="nav.landing.volunteer"
            task="LND-VOL"
            content={content}
        />
    );
}
