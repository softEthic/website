import { SectionPlaceholder } from '@/components/landing/section-placeholder';
import type { HomeContent } from '@/types/cms.generated';

// LND-HOME-04: replace this placeholder with the real section. Its content comes
// from the CMS `whatDrivesUs` section of the `home` page (app/Cms/Pages/Home.php).
export function WhatDrivesUsSection({
    content,
}: {
    content: HomeContent['whatDrivesUs'];
}) {
    return (
        <SectionPlaceholder
            nameKey="pages.home_sections.what_drives_us"
            task="LND-HOME-04"
            content={content}
        />
    );
}
