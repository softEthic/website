import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-08: replace this placeholder with the real section. Its content comes
// from the CMS `finalCta` section of the `home` page (app/Cms/Pages/Home.php).
export function FinalCtaSection({
    content,
}: {
    content: HomeContent['finalCta'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.final_cta"
            task="LND-HOME-08"
            content={content}
        />
    );
}
