
import type { HomeContent } from '@/types/cms.generated';

export function FinalCtaSection({
    content,
}: {
    content: HomeContent['finalCta'];
}) {
    return (
        <section className="relative isolate overflow-hidden bg-[#0B1530] px-5 py-28 text-white sm:px-8 lg:px-12 lg:py-36">

            {/* Background lighting */}
            <div className="pointer-events-none absolute -right-40 -top-40 h-[500px] w-[500px] rounded-full bg-blue-600/20 blur-[140px]" />
            <div className="pointer-events-none absolute -bottom-48 -left-40 h-[450px] w-[450px] rounded-full bg-cyan-500/15 blur-[140px]" />

            {/* Decorative grid */}
            <div
                className="pointer-events-none absolute inset-0 -z-10 opacity-[0.07]"
                style={{
                    backgroundImage:
                        'linear-gradient(rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.2) 1px, transparent 1px)',
                    backgroundSize: '60px 60px',
                }}
            />

            <div className="relative mx-auto max-w-7xl">

                {/* Section label */}
                <div className="mb-10 flex items-center justify-center gap-3">
                    <span className="h-2.5 w-2.5 rounded-full bg-cyan-400 shadow-[0_0_15px_rgba(34,211,238,0.8)]" />

                    <p className="text-xs font-bold uppercase tracking-[0.25em] text-cyan-300">
                        Get involved
                    </p>
                </div>

                {/* Main content */}
                <div className="mx-auto max-w-5xl text-center">

                    <h2 className="text-[clamp(3rem,8vw,7.5rem)] leading-[0.95] font-black tracking-[-0.06em]">
                        {content.heading}
                        <span className="text-cyan-400">.</span>
                    </h2>

                    {/* Decorative divider */}
                    <div className="mx-auto mt-12 h-1 w-24 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400" />

                    {/* Register button */}
                    <div className="mt-12">
                        <a
                            href="/register"
                            className="group inline-flex items-center gap-4 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 px-9 py-5 text-base font-bold text-[#0B1530] shadow-[0_10px_40px_rgba(34,211,238,0.2)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_15px_50px_rgba(34,211,238,0.35)] sm:px-11 sm:py-6 sm:text-lg"
                        >
                            {content.buttonLabel}

                            <span className="text-xl transition-transform duration-300 group-hover:translate-x-2">
                                →
                            </span>
                        </a>
                    </div>

                </div>

                {/* Bottom detail */}
                <div className="mt-24 flex flex-col items-center justify-between gap-4 border-t border-white/15 pt-8 sm:flex-row">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                        Civic Tech Moncton
                    </p>

                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">
                        Technology with a community purpose
                    </p>
                </div>

            </div>
        </section>
    );
}

