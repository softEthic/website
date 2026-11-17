
import type { HomeContent } from '@/types/cms.generated';

export function WhatDrivesUsSection({
    content,
}: {
    content: HomeContent['whatDrivesUs'];
}) {
    return (
        <section className="bg-slate-50 px-4 py-16 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-7xl">
                <div className="mx-auto mb-12 max-w-3xl text-center">
                    {content.eyebrow && (
                        <p className="mb-4 text-sm font-bold uppercase tracking-widest text-ctm-sky">
                            {content.eyebrow}
                        </p>
                    )}

                    <h2 className="text-3xl font-bold leading-tight text-ctm-navy sm:text-4xl lg:text-5xl">
                        {content.heading}
                    </h2>

                    {content.subtitle && (
                        <p className="mt-5 text-base leading-relaxed text-slate-600 sm:text-lg">
                            {content.subtitle}
                        </p>
                    )}
                </div>

                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {content.values.map((value) => (
                        <article
                            key={value.key}
                            className="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm transition-shadow hover:shadow-md"
                        >
                            <h3 className="mb-3 text-xl font-bold text-ctm-navy">
                                {value.title}
                            </h3>

                            {value.body && (
                                <p className="leading-relaxed text-slate-600">
                                    {value.body}
                                </p>
                            )}
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}

