import type { HomeContent } from '@/types/cms.generated';

export function VolunteerCtaSection({
    content,
}: {
    content: HomeContent['volunteerCta'];
}) {
    return (
        <section className="relative overflow-hidden bg-gradient-to-br from-blue-700 via-indigo-700 to-purple-800 px-4 py-24 sm:px-6 lg:px-8">
            {/* Background decoration */}
            <div className="pointer-events-none absolute -top-32 -right-32 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl" />

            <div className="pointer-events-none absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-purple-400/30 blur-3xl" />

            {/* Main container */}
            <div className="relative mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">
                {/* Image */}
                <div className="relative z-10 order-1 md:order-2">
                    {content.image ? (
                        <img
                            src={content.image.src}
                            alt={content.image.alt ?? ''}
                            className="h-[350px] w-full rounded-[2rem] object-cover shadow-2xl transition-transform duration-700 hover:scale-[1.02] sm:h-[480px]"
                        />
                    ) : (
                        <div className="flex h-[350px] items-center justify-center overflow-hidden rounded-[2rem] bg-gradient-to-br from-cyan-400 via-blue-500 to-purple-500 shadow-2xl sm:h-[480px]">
                            <div className="text-center text-white">
                                <span className="text-7xl font-black tracking-tighter sm:text-9xl">
                                    CTM
                                </span>
                                <p className="mt-3 text-sm font-semibold tracking-[4px] uppercase">
                                    Technology for community
                                </p>
                            </div>
                        </div>
                    )}

                    {/* Floating card */}
                    <div className="absolute -bottom-7 left-4 z-20 max-w-[calc(100%-1rem)] rounded-2xl border border-white/30 bg-white/95 px-5 py-5 shadow-2xl backdrop-blur-xl transition-transform duration-300 hover:-translate-y-2 sm:left-6 sm:px-6">
                        <p className="text-xs font-bold tracking-widest text-blue-600 uppercase">
                            Together we build
                        </p>
                        <p className="mt-1 text-base font-bold whitespace-nowrap text-slate-900 sm:text-lg">
                            Stronger communities.
                        </p>
                    </div>

                    {/* Decorative circle */}
                    <div className="absolute -top-6 -right-6 -z-10 h-24 w-24 rounded-full border-[12px] border-cyan-300/60" />
                </div>

                {/* Content card */}

                {/* Content card */}
                <div className="relative z-20 min-w-0 rounded-[2rem] border border-white/20 bg-white/10 p-10 shadow-2xl backdrop-blur-xl transition-transform duration-500 hover:-translate-y-1 sm:p-12 md:order-1 md:-mr-12 lg:p-14">
                    <div className="mb-10 inline-flex items-center gap-3 rounded-full border border-white/20 bg-white/10 px-4 py-2">
                        <span className="h-2 w-2 rounded-full bg-cyan-300" />

                        <p className="text-xs font-bold tracking-[2px] text-cyan-100 uppercase">
                            {content.heading}
                        </p>
                    </div>

                    {content.title && (
                        <h2 className="max-w-xl text-4xl leading-[1.1] font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                            {content.title}
                        </h2>
                    )}

                    {content.body && (
                        <p className="mt-9 max-w-lg text-base leading-8 text-blue-100 sm:text-lg">
                            {content.body}
                        </p>
                    )}

                    <button
                        type="button"
                        className="group mt-12 inline-flex max-w-full flex-wrap items-center justify-center gap-3 rounded-full bg-white px-6 py-4 text-center font-bold text-blue-700 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:bg-cyan-200 hover:shadow-xl sm:px-8"
                    >
                        {content.buttonLabel}

                        <span className="transition-transform duration-300 group-hover:translate-x-2">
                            →
                        </span>
                    </button>
                </div>
            </div>
        </section>
    );
}
