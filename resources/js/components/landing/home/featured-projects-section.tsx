import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-06: replace this placeholder with the real section. Its content comes
// from the CMS `featuredProjects` section of the `home` page (app/Cms/Pages/Home.php).
export function FeaturedProjectsSection({
    content,
}: {
    content: HomeContent['featuredProjects'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.featured_projects"
            task="LND-HOME-06"
            content={content}
        />
    );
}
