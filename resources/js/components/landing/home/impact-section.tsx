

import type { HomeContent } from '@/types/cms.generated';

export function ImpactSection({ content }: { content: HomeContent['impact'] }) {
    const impactItems = [
        {
            label: content.membersLabel,
            number: '01',
            description: 'People bringing ideas and skills together.',
            style: 'bg-blue-600 md:col-span-2',
        },
        {
            label: content.hoursLabel,
            number: '02',
            description: 'Time and effort invested in our community.',
            style: 'bg-violet-600',
        },
        {
            label: content.projectsLabel,
            number: '03',
            description: 'Ideas becoming meaningful projects.',
            style: 'bg-cyan-700',
        },
    ];

    return (
        <section className="relative overflow-hidden bg-[#0B1530] px-4 py-24 sm:px-6 lg:px-8">
            <div className="pointer-events-none absolute -top-40 right-0 h-96 w-96 rounded-full bg-blue-600/20 blur-[120px]" />
            <div className="pointer-events-none absolute -bottom-40 left-0 h-96 w-96 rounded-full bg-violet-600/20 blur-[120px]" />

            <div className="relative mx-auto max-w-7xl">
                {content.heading && (
                    <div className="mb-14 max-w-3xl">
                        <p className="mb-5 text-sm font-bold tracking-[4px] text-cyan-300 uppercase">
                            Our impact
                        </p>

                        <h2 className="text-4xl leading-tight font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                            {content.heading}
                            <span className="text-blue-400">.</span>
                        </h2>

                        <div className="mt-7 h-1 w-20 rounded-full bg-gradient-to-r from-cyan-400 to-violet-500" />
                    </div>
                )}

                <div className="grid gap-5 md:grid-cols-3">
                    {impactItems.map((item) => (
                        <div
                            key={item.number}
                            className={`group relative min-h-64 overflow-hidden rounded-3xl p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl sm:p-10 ${item.style}`}
                        >
                            <div className="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full border border-white/20 transition-transform duration-700 group-hover:scale-125" />

                            <div className="relative flex h-full flex-col justify-between gap-12">
                                <span className="text-sm font-bold tracking-[3px] text-white/60">
                                    {item.number}
                                </span>

                                <div>
                                    <h3 className="text-2xl leading-tight font-black text-white sm:text-3xl">
                                        {item.label}
                                    </h3>

                                    <p className="mt-4 max-w-xs text-sm leading-7 text-white/75">
                                        {item.description}
                                    </p>
                                </div>

                                <div className="h-1 w-10 rounded-full bg-white/70 transition-all duration-500 group-hover:w-20" />
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

