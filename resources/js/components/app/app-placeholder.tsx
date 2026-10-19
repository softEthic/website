import { Head } from '@inertiajs/react';
import { IconExternalLink, IconHammer } from '@tabler/icons-react';
import { Button } from '@/components/ui/button';
import {
    Empty,
    EmptyContent,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from '@/components/ui/empty';
import { taskUrl } from '@/lib/github';
import { useTranslation } from '@/lib/i18n';

type AppPlaceholderProps = {
    titleKey: string;
    task: string;
};

/**
 * Stand-in for an Auth, Member or Admin page that hasn't been built yet.
 * Replace the whole page component when you pick up its task.
 */
export function AppPlaceholder({ titleKey, task }: AppPlaceholderProps) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t(titleKey)} />
            <Empty className="border border-dashed">
                <EmptyHeader>
                    <EmptyMedia variant="icon">
                        <IconHammer />
                    </EmptyMedia>
                    <EmptyTitle>{t(titleKey)}</EmptyTitle>
                    <EmptyDescription>
                        {t('common.placeholder.title')}.{' '}
                        {t('common.placeholder.description')}
                    </EmptyDescription>
                </EmptyHeader>
                <EmptyContent>
                    <Button
                        variant="outline"
                        render={
                            <a
                                href={taskUrl(task)}
                                target="_blank"
                                rel="noreferrer"
                            />
                        }
                    >
                        {t('common.placeholder.view_task', { id: task })}
                        <IconExternalLink data-icon="inline-end" />
                    </Button>
                </EmptyContent>
            </Empty>
        </>
    );
}
