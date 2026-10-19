import { createInertiaApp } from '@inertiajs/react';
import AdminLayout from '@/layouts/admin-layout';
import AuthLayout from '@/layouts/auth-layout';
import MemberLayout from '@/layouts/member-layout';
import PublicLayout from '@/layouts/public-layout';

const appName = import.meta.env.VITE_APP_NAME || 'Civic Tech Moncton';

/**
 * Each area of the site gets its layout from the folder its page lives in,
 * so pages never have to declare one: pages/landing → PublicLayout,
 * pages/auth → AuthLayout, pages/member → MemberLayout, pages/admin → AdminLayout.
 */
const layouts = {
    'landing/': PublicLayout,
    'auth/': AuthLayout,
    'member/': MemberLayout,
    'admin/': AdminLayout,
};

void createInertiaApp({
    title: (title) => (title ? `${title} · ${appName}` : appName),
    layout: (name) =>
        Object.entries(layouts).find(([prefix]) =>
            name.startsWith(prefix),
        )?.[1] ?? null,
    progress: {
        color: '#2563eb',
    },
});
