import type { ReactNode } from 'react';
import { PreviewBanner } from '@/components/landing/preview-banner';
import { SiteFooter } from '@/components/landing/site-footer';
import { SiteHeader } from '@/components/landing/site-header';

/**
 * Layout for every page in `pages/landing/` (Rui's design).
 */
export default function PublicLayout({ children }: { children: ReactNode }) {
    return (
        <div className="flex min-h-svh flex-col bg-white font-display text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
            <PreviewBanner />
            <SiteHeader />
            <main className="flex-1">{children}</main>
            <SiteFooter />
        </div>
    );
}
