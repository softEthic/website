import type { Auth } from '@/types/auth';
import type { AdminCounts, Breadcrumb } from '@/types/navigation';
import type { AnnouncementContent, SiteContent } from '@/types/cms.generated';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            locale: string;
            supportedLocales: string[];
            translations: Record<string, unknown>;
            cms: { site: SiteContent; announcement: AnnouncementContent };
            cmsPreview: boolean;
            adminCounts: AdminCounts | null;
            /** Fortify's result message, e.g. after requesting a reset link. */
            status: string | null;
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
        flashDataType: {
            status?: string;
        };
        layoutProps: {
            /** Extra crumbs after the active nav item, set with setLayoutProps(). */
            breadcrumbs: Breadcrumb[];
        };
    }
}
