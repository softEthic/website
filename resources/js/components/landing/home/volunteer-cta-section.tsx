import type { HomeContent } from '@/types/cms.generated';

export function VolunteerCtaSection({
    content,
}: {
    content: HomeContent['volunteerCta'];
}) {
    return (
        <section className="px-4 py-16 sm:px-6 lg:px-8">
            <div className="mx-auto grid max-w-7xl items-center gap-10 md:grid-cols-2">
                {content.image && (
                    <img
                        src={content.image.src}
                        alt={content.image.alt ?? ''}
                        className="h-full min-h-[300px] w-full rounded-2xl object-cover"
                    />
                )}

                <div className="flex flex-col gap-5">
                    <p className="text-sm font-bold tracking-widest text-ctm-sky uppercase">
                        {content.heading}
                    </p>

                    {content.title && (
                        <h2 className="text-3xl font-bold text-ctm-navy sm:text-4xl">
                            {content.title}
                        </h2>
                    )}

                    {content.body && (
                        <p className="text-base leading-relaxed text-slate-600">
                            {content.body}
                        </p>
                    )}

                    <button
                        type="button"
                        className="w-fit rounded-full bg-ctm-navy px-6 py-3 font-semibold text-white transition-colors hover:bg-ctm-sky"
                    >
                        {content.buttonLabel}
                    </button>
                </div>
            </div>
        </section>
    );
}
