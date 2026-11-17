import { Head } from '@inertiajs/react';
import type { ComponentType } from 'react';
import { HeroSection } from '@/components/landing/home/hero-section';
import { VolunteerCtaSection } from '@/components/landing/home/volunteer-cta-section';
import { HowWeOperateSection } from '@/components/landing/home/how-we-operate-section';
import { WhatDrivesUsSection } from '@/components/landing/home/what-drives-us-section';
import { ImpactSection } from '@/components/landing/home/impact-section';
import { FeaturedProjectsSection } from '@/components/landing/home/featured-projects-section';
import { UpcomingEventsSection } from '@/components/landing/home/upcoming-events-section';
import { FinalCtaSection } from '@/components/landing/home/final-cta-section';
import { useTranslation } from '@/lib/i18n';
import type { HomeContent } from '@/types/cms.generated';

type HomeSection = HomeContent['sections'][number];

/**
 * One component per CMS section, so sections can be built in parallel.
 */
const sectionComponents: {
    [Key in HomeSection]: ComponentType<{ content: HomeContent[Key] }>;
} = {
    hero: HeroSection,
    volunteerCta: VolunteerCtaSection,
    howWeOperate: HowWeOperateSection,
    whatDrivesUs: WhatDrivesUsSection,
    impact: ImpactSection,
    featuredProjects: FeaturedProjectsSection,
    upcomingEvents: UpcomingEventsSection,
    finalCta: FinalCtaSection,
};

/**
 * Home page (LND-HOME). Content comes from the CMS `home` page; sections are
 * rendered in the order editors chose, without the ones they hid.
 */
export default function Home({ content }: { content: HomeContent }) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={content.seo.title ?? t('common.tagline')} />


            {content.sections.map((key) => (
                <HomeSectionRenderer key={key} name={key} content={content} />
            ))}
        </>
    );
}

function HomeSectionRenderer<Key extends HomeSection>({
    name,
    content,
}: {
    name: Key;
    content: HomeContent;
}) {
    const Section = sectionComponents[name] as ComponentType<{
        content: HomeContent[Key];
    }>;

    return <Section content={content[name]} />;
}
