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
        <section className="relative flex min-h-[650px] w-full items-center overflow-hidden bg-[#0B1530] sm:min-h-[750px] lg:min-h-[820px]">
            {/* Background video */}
            {content.video && (
                <>
                    {embedUrl ? (
                        <>
                            {!prefersReducedMotion || embedStarted ? (
                                <iframe
                                    className="absolute inset-0 h-full w-full object-cover"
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
                                        className="absolute bottom-8 left-6 z-30 rounded-full bg-white px-6 py-3 font-bold text-[#0B1530] transition hover:bg-cyan-100 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:left-10"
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
                                className="absolute bottom-8 left-6 z-30 rounded-full border border-white/30 bg-white/10 px-6 py-3 font-semibold text-white backdrop-blur-xl transition hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:left-10"
                            >
                                {isPaused ? '▶ Play video' : 'Ⅱ Pause video'}
                            </button>
                        </>
                    )}
                </>
            )}

            {/* Cinematic overlays */}
            <div className="absolute inset-0 bg-gradient-to-r from-[#071126]/95 via-[#0B1530]/75 to-[#0B1530]/20" />

            <div className="absolute inset-0 bg-gradient-to-t from-[#0B1530]/90 via-transparent to-[#0B1530]/30" />

            {/* Decorative lighting */}
            <div className="pointer-events-none absolute -top-40 right-0 h-[500px] w-[500px] rounded-full bg-blue-600/20 blur-[140px]" />

            <div className="pointer-events-none absolute bottom-0 left-1/3 h-64 w-64 rounded-full bg-violet-600/15 blur-[120px]" />

            {/* Main content */}
            <div className="relative z-10 mx-auto w-full max-w-7xl px-6 py-32 sm:px-10 lg:px-12">
                <div className="max-w-4xl">
                    {/* Eyebrow */}
                    <div className="hero-enter hero-delay-1 mb-8 inline-flex items-center gap-3 rounded-full border border-white/20 bg-white/10 px-5 py-3 backdrop-blur-xl">
                        <span className="h-2 w-2 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]" />

                        <span className="text-xs font-bold tracking-[3px] text-cyan-100 uppercase">
                            Civic Tech Moncton
                        </span>
                    </div>

                    {/* Main heading */}
                    <h1 className="hero-enter hero-delay-2 max-w-4xl text-5xl leading-[1.05] font-black tracking-tight text-white sm:text-6xl lg:text-8xl">
                        {content.title ||
                            'Building Stronger Communities Together'}
                    </h1>

                    {/* Accent line */}
                    <div className="hero-enter hero-delay-3 mt-8 h-1.5 w-24 rounded-full bg-gradient-to-r from-cyan-400 to-violet-500" />

                    {/* Description */}
                    {content.quote && (
                        <p className="hero-enter hero-delay-4 mt-8 max-w-2xl text-lg leading-8 text-slate-200 sm:text-xl">
                            {content.quote}
                        </p>
                    )}
                </div>

                {/* Bottom information */}
                {content.videoCaption && (
                    <div className="mt-16 flex justify-end">
                        <p className="max-w-sm rounded-2xl border border-white/20 bg-white/10 px-6 py-4 text-sm leading-6 text-white/90 backdrop-blur-xl">
                            {content.videoCaption}
                        </p>
                    </div>
                )}
            </div>
        </section>
    );
}
