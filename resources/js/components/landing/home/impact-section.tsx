import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-05: replace this placeholder with the real section. Its content comes
// from the CMS `impact` section of the `home` page (app/Cms/Pages/Home.php).
export function ImpactSection({ content }: { content: HomeContent['impact'] }) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.impact"
            task="LND-HOME-05"
            content={content}
        />
    );
}
