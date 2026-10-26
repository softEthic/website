import { CmsPreview } from '@/components/landing/cms-preview';
import { TaskLink } from '@/components/landing/landing-placeholder';
import { useTranslation } from '@/lib/i18n';

type SectionPlaceholderProps = {
    nameKey: string;
    task: string;
    /** The section's CMS content, previewed until the real design is built. */
    content?: unknown;
};

/**
 * Stand-in for one section of a landing page. Each section lives in its own
 * component file so contributors can build them in parallel.
 */
export function SectionPlaceholder({
    nameKey,
    task,
    content,
}: SectionPlaceholderProps) {
    const { t } = useTranslation();

    return (
        <section className="border-b border-dashed border-slate-200 px-4 py-16 sm:px-6 lg:px-8">
            <div className="mx-auto flex max-w-5xl flex-col items-center gap-3 text-center">
                <span className="text-xs font-bold tracking-widest text-blue-600 uppercase">
                    {task}
                </span>
                <h2 className="text-2xl font-extrabold tracking-tight text-slate-900">
                    {t(nameKey)}
                </h2>
                <p className="font-lato text-sm text-slate-500">
                    {t('common.placeholder.section_title')}
                </p>
                <TaskLink task={task} />
                {content !== undefined && <CmsPreview value={content} />}
            </div>
        </section>
    );
}
