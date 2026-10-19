import {
    IconBook,
    IconClock,
    IconCompass,
    IconFolders,
    IconLayoutDashboard,
    IconSettings,
    IconSparkles,
    IconUser,
    IconUsers,
} from '@tabler/icons-react';
import member from '@/routes/member';
import type { NavGroup } from '@/types';

export const memberNav: NavGroup[] = [
    {
        items: [
            {
                titleKey: 'nav.member.dashboard',
                href: member.dashboard.url(),
                icon: IconLayoutDashboard,
                task: 'MBR-DASH',
            },
            {
                titleKey: 'nav.member.hours',
                href: member.hours.url(),
                icon: IconClock,
                task: 'MBR-HOURS',
            },
            {
                titleKey: 'nav.member.profile',
                href: member.profile.url(),
                icon: IconUser,
                task: 'MBR-PROFILE',
            },
            {
                titleKey: 'nav.member.skills',
                href: member.skills.url(),
                icon: IconSparkles,
                task: 'MBR-PROFILE',
            },
            {
                titleKey: 'nav.member.projects',
                href: member.projects.url(),
                icon: IconFolders,
                task: 'MBR-PROJ',
            },
            {
                titleKey: 'nav.member.explore',
                href: member.explore.url(),
                icon: IconCompass,
                task: 'MBR-PROJ',
            },
            {
                titleKey: 'nav.member.roster',
                href: member.roster.url(),
                icon: IconUsers,
                task: 'MBR-ROSTER',
            },
            {
                titleKey: 'nav.member.playbook',
                href: member.playbook.url(),
                icon: IconBook,
                task: 'MBR-PLAYBOOK-01',
            },
            {
                titleKey: 'nav.member.settings',
                href: member.settings.url(),
                icon: IconSettings,
                task: 'MBR-SETTINGS-01',
            },
        ],
    },
];
