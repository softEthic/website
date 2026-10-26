import { usePage } from '@inertiajs/react';
import { IconEye } from '@tabler/icons-react';
import { useTranslation } from '@/lib/i18n';

/**
 * Shown above the site while viewing an unpublished draft from the admin
 * editor's preview link (ADM-CMS-03).
 */
export function PreviewBanner() {
    const { t } = useTranslation();
    const { cmsPreview } = usePage().props;

    if (!cmsPreview) {
        return null;
    }

    return (
        <div
            role="status"
            className="flex items-center justify-center gap-2 bg-ctm-navy px-4 py-2 text-center text-sm font-bold text-white"
        >
            <IconEye className="size-4 shrink-0" />
            {t('common.cms_preview')}
        </div>
    );
}
