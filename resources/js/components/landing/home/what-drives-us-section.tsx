import type { HomeContent } from '@/types/cms.generated';

export function WhatDrivesUsSection({
    content,
}: {
    content: HomeContent['whatDrivesUs'];
}) {
    const cardStyles = [
        'from-blue-600 to-indigo-800',
        'from-violet-600 to-purple-900',
        'from-cyan-600 to-teal-800',
    ];

    return (
        <section className="relative overflow-hidden bg-[#0B1530] px-4 py-24 sm:px-6 lg:px-8">
            {/* Background decoration */}
            <div className="pointer-events-none absolute -top-40 -left-40 h-96 w-96 rounded-full bg-blue-600/20 blur-[120px]" />
            <div className="pointer-events-none absolute right-0 -bottom-40 h-96 w-96 rounded-full bg-purple-600/20 blur-[120px]" />

            <div className="relative mx-auto max-w-7xl">
                {/* Section heading */}
                <div className="mb-16 max-w-3xl">
                    {content.eyebrow && (
                        <div className="mb-6 inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/5 px-5 py-2">
                            <span className="h-2 w-2 rounded-full bg-cyan-400" />

                            <p className="text-xs font-bold tracking-[3px] text-cyan-300 uppercase">
                                {content.eyebrow}
                            </p>
                        </div>
                    )}

                    <h2 className="text-4xl leading-tight font-black tracking-tight text-white sm:text-5xl lg:text-7xl">
                        {content.heading}
                    </h2>

                    {content.subtitle && (
                        <p className="mt-7 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                            {content.subtitle}
                        </p>
                    )}

                    <div className="mt-8 h-1 w-20 rounded-full bg-gradient-to-r from-cyan-400 to-violet-500" />
                </div>

                {/* Values cards */}
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {content.values.map((value, index) => (
                        <article
                            key={value.key}
                            className={`group relative min-h-80 overflow-hidden rounded-[2rem] bg-gradient-to-br ${cardStyles[index % cardStyles.length]} p-8 shadow-xl transition-all duration-500 hover:-translate-y-3 hover:shadow-2xl sm:p-10`}
                        >
                            {/* Decorative circle */}
                            <div className="pointer-events-none absolute -top-16 -right-16 h-64 w-64 rounded-full border border-white/20 transition-transform duration-700 group-hover:scale-125" />

                            <div className="pointer-events-none absolute -top-8 -right-8 h-48 w-48 rounded-full border border-white/10" />

                            <div className="relative flex h-full flex-col justify-between gap-12">
                                <div className="flex items-center justify-between">
                                    <span className="text-sm font-bold tracking-[3px] text-white/60">
                                        VALUE{' '}
                                        {String(index + 1).padStart(2, '0')}
                                    </span>

                                    <span className="text-3xl font-light text-white/70 transition-transform duration-500 group-hover:rotate-45">
                                        ↗
                                    </span>
                                </div>

                                <div>
                                    <h3 className="text-2xl leading-tight font-black text-white sm:text-3xl">
                                        {value.title}
                                    </h3>

                                    {value.body && (
                                        <p className="mt-5 text-sm leading-7 text-white/80 sm:text-base">
                                            {value.body}
                                        </p>
                                    )}
                                </div>

                                <div className="h-1 w-12 rounded-full bg-white/70 transition-all duration-500 group-hover:w-24" />
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
