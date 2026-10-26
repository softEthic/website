import type { Auth } from '@/types/auth';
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
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
        flashDataType: {
            status?: string;
        };
    }
}
