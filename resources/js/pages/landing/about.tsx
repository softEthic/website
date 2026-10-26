import { LandingPlaceholder } from '@/components/landing/landing-placeholder';
import type { AboutContent } from '@/types/cms.generated';

/**
 * LND-ABOUT: content comes from the CMS `about` page (app/Cms/Pages/About.php).
 */
export default function About({ content }: { content: AboutContent }) {
    return (
        <LandingPlaceholder
            titleKey="nav.landing.about"
            task="LND-ABOUT"
            content={content}
        />
    );
}
