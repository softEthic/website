import { useEffect, useRef, useState } from 'react';
import type { HomeContent } from '@/types/cms.generated';

function getEmbedUrl(src: string): string | null {
    let url: URL;

    try {
        url = new URL(src, 'https://local.invalid');
    } catch {
        return null;
    }

    const host = url.hostname.replace(/^(www\.|m\.)/, '').toLowerCase();
    const path = url.pathname;

    if (host === 'youtu.be') {
        const id = path.slice(1).split('/')[0];

        return /^[A-Za-z0-9_-]{6,20}$/.test(id)
            ? `https://www.youtube-nocookie.com/embed/${id}`
            : null;
    }

    if (['youtube.com', 'youtube-nocookie.com'].includes(host)) {
        const id =
            url.searchParams.get('v') ??
            path.match(/^\/(embed|shorts|live)\/([^/]+)/)?.[2];

        return id && /^[A-Za-z0-9_-]{6,20}$/.test(id)
            ? `https://www.youtube-nocookie.com/embed/${id}`
            : null;
    }

    if (['vimeo.com', 'player.vimeo.com'].includes(host)) {
        const id = path.match(/\/(\d{5,12})(?:\/|$)/)?.[1];

        return id ? `https://player.vimeo.com/video/${id}` : null;
    }

    return null;
}

export function HeroSection({ content }: { content: HomeContent['hero'] }) {
    const videoRef = useRef<HTMLVideoElement>(null);

    const [prefersReducedMotion, setPrefersReducedMotion] = useState(true);
    const [isPaused, setIsPaused] = useState(true);
    const [embedStarted, setEmbedStarted] = useState(false);

    const embedUrl = content.video ? getEmbedUrl(content.video.src) : null;

    useEffect(() => {
        const mediaQuery = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        );

        const updateMotionPreference = () => {
            setPrefersReducedMotion(mediaQuery.matches);
        };

        updateMotionPreference();

        mediaQuery.addEventListener('change', updateMotionPreference);

        return () => {
            mediaQuery.removeEventListener('change', updateMotionPreference);
        };
    }, []);

    useEffect(() => {
        if (!content.video || embedUrl) {
            return;
        }

        const video = videoRef.current;

        if (!video) {
            return;
        }

        if (prefersReducedMotion) {
            video.pause();
            setIsPaused(true);
            return;
        }

        video.play().catch(() => {
            setIsPaused(true);
        });
    }, [content.video, embedUrl, prefersReducedMotion]);

    function toggleVideo() {
        const video = videoRef.current;

        if (!video) {
            return;
        }

        if (video.paused) {
            video.play().catch(() => setIsPaused(true));
        } else {
            video.pause();
        }
    }

    return (
        <section className="relative aspect-video w-full overflow-hidden bg-ctm-navy">
            {content.video && (
                <>
                    {embedUrl ? (
                        <>
                            {!prefersReducedMotion || embedStarted ? (
                                <iframe
                                    className="absolute inset-0 h-full w-full"
                                    src={
                                        embedStarted
                                            ? `${embedUrl}?autoplay=1`
                                            : embedUrl
                                    }
                                    title="Homepage background video"
                                    allow="autoplay; encrypted-media; picture-in-picture"
                                    allowFullScreen
                                />
                            ) : (
                                <>
                                    {content.video.poster && (
                                        <img
                                            src={content.video.poster}
                                            alt=""
                                            className="absolute inset-0 h-full w-full object-cover"
                                        />
                                    )}

                                    <button
                                        type="button"
                                        onClick={() => setEmbedStarted(true)}
                                        className="absolute bottom-6 left-6 z-20 rounded-full bg-white px-5 py-3 font-semibold text-ctm-navy hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                                    >
                                        Play video
                                    </button>
                                </>
                            )}
                        </>
                    ) : (
                        <>
                            <video
                                ref={videoRef}
                                className="absolute inset-0 h-full w-full object-cover"
                                src={content.video.src}
                                poster={content.video.poster ?? undefined}
                                autoPlay={!prefersReducedMotion}
                                muted
                                loop={!prefersReducedMotion}
                                playsInline
                                onPlay={() => setIsPaused(false)}
                                onPause={() => setIsPaused(true)}
                                onEnded={() => setIsPaused(true)}
                            />

                            <button
                                type="button"
                                onClick={toggleVideo}
                                aria-label={
                                    isPaused
                                        ? 'Play background video'
                                        : 'Pause background video'
                                }
                                className="absolute bottom-6 left-6 z-20 rounded-full bg-white px-5 py-3 font-semibold text-ctm-navy hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                            >
                                {isPaused ? 'Play video' : 'Pause video'}
                            </button>
                        </>
                    )}
                </>
            )}

            <div className="pointer-events-none absolute inset-0 bg-black/40" />

            <div className="relative z-10 flex h-full flex-col items-center justify-center px-4 text-center text-white">
                <h1 className="max-w-4xl text-4xl font-bold sm:text-5xl lg:text-7xl">
                    {content.title || 'Building Stronger Communities Together'}
                </h1>

                {content.quote && (
                    <p className="mt-6 max-w-2xl text-lg sm:text-xl">
                        {content.quote}
                    </p>
                )}
            </div>

            {content.videoCaption && (
                <p className="absolute right-6 bottom-6 z-10 text-sm text-white">
                    {content.videoCaption}
                </p>
            )}
        </section>
    );
}
