import {
    IconCalendarEvent,
    IconClockCheck,
    IconFileText,
    IconFolders,
    IconLayoutDashboard,
    IconMail,
    IconPhoto,
    IconQrcode,
    IconSettings,
    IconShieldCheck,
    IconTags,
    IconUsers,
} from '@tabler/icons-react';
import admin from '@/routes/admin';
import type { NavGroup } from '@/types';

export const adminNav: NavGroup[] = [
    {
        titleKey: 'nav.admin.groups.overview',
        items: [
            {
                titleKey: 'nav.admin.dashboard',
                href: admin.dashboard.url(),
                icon: IconLayoutDashboard,
                task: 'ADM-DASH',
            },
        ],
    },
    {
        titleKey: 'nav.admin.groups.community',
        items: [
            {
                titleKey: 'nav.admin.members',
                href: admin.members.index.url(),
                icon: IconUsers,
                task: 'ADM-MEM',
            },
            {
                titleKey: 'nav.admin.verifications',
                href: admin.verifications.index.url(),
                icon: IconShieldCheck,
                countKey: 'verifications',
                task: 'ADM-VER',
            },
            {
                titleKey: 'nav.admin.messages',
                href: admin.messages.url(),
                icon: IconMail,
                task: 'ADM-MSG-01',
            },
        ],
    },
    {
        titleKey: 'nav.admin.groups.operations',
        items: [
            {
                titleKey: 'nav.admin.attendance',
                href: admin.attendance.url(),
                icon: IconQrcode,
                task: 'ADM-ATT',
            },
            {
                titleKey: 'nav.admin.hours',
                href: admin.hours.url(),
                icon: IconClockCheck,
                task: 'ADM-HRS',
            },
            {
                titleKey: 'nav.admin.events',
                href: admin.events.url(),
                icon: IconCalendarEvent,
                task: 'ADM-EVT',
            },
            {
                titleKey: 'nav.admin.projects',
                href: admin.projects.url(),
                icon: IconFolders,
                task: 'ADM-PROJ',
            },
        ],
    },
    {
        titleKey: 'nav.admin.groups.website',
        items: [
            {
                titleKey: 'nav.admin.content',
                href: admin.content.index.url(),
                icon: IconFileText,
                task: 'ADM-CMS',
            },
            {
                titleKey: 'nav.admin.media',
                href: admin.media.index.url(),
                icon: IconPhoto,
                task: 'ADM-MEDIA-01',
            },
        ],
    },
    {
        titleKey: 'nav.admin.groups.system',
        items: [
            {
                titleKey: 'nav.admin.skills',
                href: admin.skills.url(),
                icon: IconTags,
                task: 'ADM-SKILL-01',
            },
            {
                titleKey: 'nav.admin.settings',
                href: admin.settings.url(),
                icon: IconSettings,
                task: 'ADM-SET',
            },
        ],
    },
];
