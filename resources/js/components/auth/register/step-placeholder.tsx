import { IconExternalLink } from '@tabler/icons-react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { taskUrl } from '@/lib/github';
import { useTranslation } from '@/lib/i18n';

/**
 * Stand-in for a wizard step that isn't built yet. The step's component
 * replaces it when its task is picked up; the wizard already validates and
 * submits the step's fields.
 */
export function StepPlaceholder({
    task,
    fields,
}: {
    task: string;
    fields: string[];
}) {
    const { t } = useTranslation();

    return (
        <Alert>
            <AlertTitle>{t('common.placeholder.section_title')}</AlertTitle>
            <AlertDescription className="flex flex-col gap-2">
                <code className="text-xs">{fields.join(', ')}</code>
                <Button
                    variant="outline"
                    size="sm"
                    className="self-start"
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
            </AlertDescription>
        </Alert>
    );
}
