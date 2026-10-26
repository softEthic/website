import { useTranslation } from '@/lib/i18n';

/**
 * Developer preview of CMS content shown inside placeholders, so whoever
 * builds a page or section sees exactly which fields and values it receives.
 * Delete it from a section once the real design is built.
 */
export function CmsPreview({ value }: { value: unknown }) {
    const { t } = useTranslation();

    return (
        <div className="w-full max-w-3xl rounded-2xl border border-dashed border-blue-200 bg-blue-50/40 p-4 text-left">
            <p className="mb-3 text-xs font-bold tracking-widest text-blue-600 uppercase">
                {t('common.placeholder.cms_content')}
            </p>
            <PreviewValue value={value} />
        </div>
    );
}

/**
 * Previews every visible section of a CMS page, in the editor's order.
 */
export function CmsPagePreview({
    content,
}: {
    content: Record<string, unknown>;
}) {
    const sections = Array.isArray(content.sections)
        ? content.sections.filter(
              (key): key is string => typeof key === 'string',
          )
        : null;

    if (sections === null) {
        return <CmsPreview value={content} />;
    }

    return (
        <div className="flex w-full flex-col items-center gap-6">
            {sections.map((key) => (
                <div
                    key={key}
                    className="flex w-full flex-col items-center gap-2"
                >
                    <code className="text-sm font-bold text-ctm-navy">
                        {key}
                    </code>
                    <CmsPreview value={content[key]} />
                </div>
            ))}
        </div>
    );
}

function PreviewValue({ value }: { value: unknown }) {
    const { t } = useTranslation();

    if (value === null || value === undefined || value === '') {
        return (
            <span className="text-slate-400 italic">
                {t('common.placeholder.cms_empty')}
            </span>
        );
    }

    if (typeof value === 'string') {
        return <span className="text-slate-700">{stripHtml(value)}</span>;
    }

    if (typeof value === 'number' || typeof value === 'boolean') {
        return <span className="text-slate-700">{String(value)}</span>;
    }

    if (Array.isArray(value)) {
        return (
            <div className="flex flex-col gap-2">
                <span className="text-xs text-slate-500">
                    {t('common.placeholder.cms_items', { count: value.length })}
                </span>
                {value.map((item, index) => (
                    <div
                        key={index}
                        className="rounded-xl border border-slate-200 bg-white p-3"
                    >
                        <PreviewValue value={item} />
                    </div>
                ))}
            </div>
        );
    }

    if (typeof value === 'object') {
        return (
            <dl className="grid grid-cols-1 gap-x-4 gap-y-2 text-sm sm:grid-cols-[minmax(0,10rem)_1fr]">
                {Object.entries(value).map(([key, entry]) => (
                    <div key={key} className="contents">
                        <dt className="font-mono text-xs text-slate-500 sm:pt-0.5">
                            {key}
                        </dt>
                        <dd>
                            <PreviewValue value={entry} />
                        </dd>
                    </div>
                ))}
            </dl>
        );
    }

    return null;
}

function stripHtml(text: string): string {
    return text.replace(/<[^>]*>/g, '').trim();
}
