import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-01: replace this placeholder with the real section. Its content comes
// from the CMS `hero` section of the `home` page (app/Cms/Pages/Home.php).
export function HeroSection({ content }: { content: HomeContent['hero'] }) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.hero"
            task="LND-HOME-01"
            content={content}
        />
    );
}
