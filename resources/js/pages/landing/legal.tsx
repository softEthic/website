import { LandingPlaceholder } from '@/components/landing/landing-placeholder';
import type { PrivacyContent } from '@/types/cms.generated';

type LegalProps = {
    page:
        | 'code_of_conduct'
        | 'privacy'
        | 'intellectual_property'
        | 'nda'
        | 'membership_terms';
    /** The five legal documents share one schema (app/Cms/Pages/Legal). */
    content: PrivacyContent;
};

export default function Legal({ page, content }: LegalProps) {
    return (
        <LandingPlaceholder
            titleKey={`nav.landing.${page}`}
            task="LND-LEGAL-01"
            content={content}
        />
    );
}
