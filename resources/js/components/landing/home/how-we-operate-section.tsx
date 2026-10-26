import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-03: replace this placeholder with the real section. Its content comes
// from the CMS `howWeOperate` section of the `home` page (app/Cms/Pages/Home.php).
export function HowWeOperateSection({
    content,
}: {
    content: HomeContent['howWeOperate'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.how_we_operate"
            task="LND-HOME-03"
            content={content}
        />
    );
}
