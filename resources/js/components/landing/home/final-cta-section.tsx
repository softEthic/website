import type { HomeContent } from '@/types/cms.generated';

export function FinalCtaSection({
    content,
}: {
    content: HomeContent['finalCta'];
}) {
    return (
        <section className="bg-white px-4 py-20 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-5xl text-center">
                <h2 className="mb-8 text-3xl font-bold text-black">
                    {content.heading}
                </h2>

                <a
                    href="/register"
                    className="inline-block rounded-full bg-ctm-sky px-8 py-4 font-semibold text-ctm-navy transition hover:bg-white"
                >
                    {content.buttonLabel}
                </a>
            </div>
        </section>
    );
}
