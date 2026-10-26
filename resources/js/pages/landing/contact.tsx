import { LandingPlaceholder } from '@/components/landing/landing-placeholder';
import type { ContactContent } from '@/types/cms.generated';

/**
 * LND-CONTACT: content comes from the CMS `contact` page (app/Cms/Pages/Contact.php).
 */
export default function Contact({ content }: { content: ContactContent }) {
    return (
        <LandingPlaceholder
            titleKey="nav.landing.contact"
            task="LND-CONTACT"
            content={content}
        />
    );
}
