import type { HomeContent } from '@/types/cms.generated';

export function HowWeOperateSection({
    content,
}: {
    content: HomeContent['howWeOperate'];
}) {
    return (
        <section className="px-4 py-16 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-7xl">
                <h2 className="mb-12 text-3xl font-bold text-ctm-navy sm:text-4xl">
                    {content.heading}
                </h2>

                <div className="flex flex-col gap-12">
                    {content.blocks.map((block, index) => (
                        <div
                            key={block.key}
                            className={`grid items-center gap-8 md:grid-cols-2 ${
                                index % 2 === 1
                                    ? 'md:[&>div:first-child]:order-2'
                                    : ''
                            }`}
                        >
                            {(block.image || block.video) && (
                                <div>
                                    {block.image && (
                                        <img
                                            src={block.image.src}
                                            alt={block.image.alt ?? ''}
                                            className="w-full rounded-2xl object-cover"
                                        />
                                    )}

                                    {!block.image && block.video && (
                                        <video
                                            src={block.video.src}
                                            poster={
                                                block.video.poster ?? undefined
                                            }
                                            controls
                                            playsInline
                                            className="w-full rounded-2xl"
                                        />
                                    )}
                                </div>
                            )}

                            <div className="flex flex-col gap-4">
                                {block.eyebrow && (
                                    <p className="text-sm font-bold tracking-widest text-ctm-sky uppercase">
                                        {block.eyebrow}
                                    </p>
                                )}

                                <h3 className="text-2xl font-bold text-ctm-navy">
                                    {block.title}
                                </h3>

                                {block.body && (
                                    <p className="leading-relaxed text-slate-600">
                                        {block.body}
                                    </p>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
