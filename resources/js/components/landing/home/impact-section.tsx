
import type { HomeContent } from '@/types/cms.generated';

export function ImpactSection({
    content,
}: {
    content: HomeContent['impact'];
}) {
    const impactItems = [
        {
            label: content.membersLabel,
            number: '01',
        },
        {
            label: content.hoursLabel,
            number: '02',
        },
        {
            label: content.projectsLabel,
            number: '03',
        },
    ];

    return (
        <section className="bg-ctm-navy px-4 py-16 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-7xl">
                {content.heading && (
                    <h2 className="mb-12 text-center text-3xl font-bold text-white sm:text-4xl">
                        {content.heading}
                    </h2>
                )}

                <div className="grid gap-6 sm:grid-cols-3">
                    {impactItems.map((item) => (
                        <div
                            key={item.number}
                            className="rounded-2xl border border-white/20 bg-white/5 p-8 text-center"
                        >
                            <p className="mb-4 text-sm font-bold tracking-widest text-ctm-sky">
                                {item.number}
                            </p>

                            <h3 className="text-xl font-bold text-white sm:text-2xl">
                                {item.label}
                            </h3>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

