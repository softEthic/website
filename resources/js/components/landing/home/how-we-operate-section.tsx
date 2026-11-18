import type { HomeContent } from '@/types/cms.generated';

export function HowWeOperateSection({
    content,
}: {
    content: HomeContent['howWeOperate'];
}) {
    return (
        <section className="relative overflow-hidden bg-[#0B1530] px-5 py-24 text-white sm:px-8 lg:px-12 lg:py-32">
            {/* Background lighting */}
            <div className="pointer-events-none absolute top-20 -right-40 h-[500px] w-[500px] rounded-full bg-blue-600/15 blur-[140px]" />
            <div className="pointer-events-none absolute -bottom-40 -left-40 h-[400px] w-[400px] rounded-full bg-cyan-500/10 blur-[130px]" />

            <div className="relative mx-auto max-w-[1440px]">
                {/* Section introduction */}
                <div className="mb-20 border-b border-white/15 pb-12 lg:mb-28">
                    <div className="mb-8 flex items-center gap-3">
                        <span className="h-2.5 w-2.5 rounded-full bg-cyan-400 shadow-[0_0_15px_rgba(34,211,238,0.8)]" />

                        <p className="text-xs font-bold tracking-[0.25em] text-cyan-300 uppercase">
                            Discover our community
                        </p>
                    </div>

                    <h2 className="max-w-5xl text-[clamp(3rem,7vw,7rem)] leading-[0.95] font-black tracking-[-0.06em]">
                        {content.heading}
                        <span className="text-cyan-400">.</span>
                    </h2>

                    <div className="mt-10 flex flex-wrap items-center justify-between gap-4">
                        <p className="text-xs font-semibold tracking-[0.2em] text-slate-400 uppercase">
                            Greater Moncton · New Brunswick
                        </p>

                        <span className="text-sm font-bold tracking-widest text-white/30">
                            OUR APPROACH
                        </span>
                    </div>
                </div>

                {/* Editorial content */}
                <div>
                    {content.blocks.map((block, index) => (
                        <article
                            key={block.key}
                            className="group grid gap-8 border-b border-white/15 py-14 first:pt-0 last:border-b-0 last:pb-0 lg:grid-cols-[0.22fr_0.78fr] lg:gap-12 lg:py-20"
                        >
                            {/* Oversized number */}
                            <div className="flex items-start justify-between lg:block">
                                <span className="text-7xl leading-none font-black tracking-[-0.08em] text-blue-400 transition-colors duration-300 group-hover:text-cyan-300 sm:text-8xl lg:text-9xl">
                                    {String(index + 1).padStart(2, '0')}
                                </span>

                                <span className="mt-3 text-xs font-bold tracking-[0.2em] text-slate-500 uppercase lg:mt-8 lg:block">
                                    CHAPTER {String(index + 1).padStart(2, '0')}
                                </span>
                            </div>

                            {/* Text and media */}
                            <div className="grid gap-10 lg:grid-cols-2 lg:gap-16">
                                <div>
                                    {block.eyebrow && (
                                        <p className="mb-5 text-xs font-bold tracking-[0.22em] text-cyan-300 uppercase">
                                            {block.eyebrow}
                                        </p>
                                    )}

                                    <h3 className="max-w-xl text-3xl leading-[1.08] font-black tracking-tight text-white transition-colors duration-300 group-hover:text-cyan-100 sm:text-4xl lg:text-5xl">
                                        {block.title}
                                    </h3>

                                    <div className="mt-8 h-1 w-16 rounded-full bg-gradient-to-r from-cyan-400 to-blue-600 transition-all duration-500 group-hover:w-28" />
                                </div>

                                <div className="flex flex-col justify-center">
                                    {block.body && (
                                        <p className="max-w-xl text-base leading-8 text-slate-300 sm:text-lg sm:leading-9">
                                            {block.body}
                                        </p>
                                    )}

                                    {(block.image || block.video) && (
                                        <div className="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-white/5 shadow-2xl">
                                            {block.image && (
                                                <img
                                                    src={block.image.src}
                                                    alt={block.image.alt ?? ''}
                                                    className="aspect-[16/9] w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                />
                                            )}

                                            {!block.image && block.video && (
                                                <video
                                                    src={block.video.src}
                                                    poster={
                                                        block.video.poster ??
                                                        undefined
                                                    }
                                                    controls
                                                    playsInline
                                                    className="aspect-[16/9] w-full object-cover"
                                                />
                                            )}
                                        </div>
                                    )}
                                </div>
                            </div>
                        </article>
                    ))}
                </div>

                {/* Closing detail */}
                <div className="mt-20 flex items-center gap-5 border-t border-white/15 pt-8">
                    <span className="h-3 w-3 rotate-45 bg-cyan-400" />

                    <p className="text-xs font-bold tracking-[0.2em] text-slate-400 uppercase">
                        Technology with a community purpose
                    </p>
                </div>
            </div>
        </section>
    );
}
