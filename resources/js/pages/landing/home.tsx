import { Head } from '@inertiajs/react';
import { HeroSection } from '@/components/landing/home/hero-section';
import { VolunteerCtaSection } from '@/components/landing/home/volunteer-cta-section';
import { HowWeOperateSection } from '@/components/landing/home/how-we-operate-section';
import { WhatDrivesUsSection } from '@/components/landing/home/what-drives-us-section';
import { ImpactSection } from '@/components/landing/home/impact-section';
import { FeaturedProjectsSection } from '@/components/landing/home/featured-projects-section';
import { UpcomingEventsSection } from '@/components/landing/home/upcoming-events-section';
import { FinalCtaSection } from '@/components/landing/home/final-cta-section';
import { useTranslation } from '@/lib/i18n';

/**
 * Home page (LND-HOME). Each section is its own component in
 * components/landing/home/ so they can be built in parallel.
 */
export default function Home() {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('common.tagline')} />
            <HeroSection />
            <VolunteerCtaSection />
            <HowWeOperateSection />
            <WhatDrivesUsSection />
            <ImpactSection />
            <FeaturedProjectsSection />
            <UpcomingEventsSection />
            <FinalCtaSection />
        </>
    );
}
