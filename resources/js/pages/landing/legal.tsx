import { LandingPlaceholder } from '@/components/landing/landing-placeholder';

type LegalProps = {
    page: 'code_of_conduct' | 'privacy';
};

export default function Legal({ page }: LegalProps) {
    return (
        <LandingPlaceholder
            titleKey={`nav.landing.${page}`}
            task="LND-LEGAL-01"
        />
    );
}
