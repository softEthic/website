import { Head } from '@inertiajs/react';
import { IconHammer } from '@tabler/icons-react';
import { useTranslation } from '@/lib/i18n';
import { taskUrl } from '@/lib/github';

type LandingPlaceholderProps = {
    titleKey: string;
    task: string;
};

/**
 * Stand-in for a landing page that hasn't been built yet. Replace the whole
 * page component when you pick up its task.
 */
export function LandingPlaceholder({
    titleKey,
    task,
}: LandingPlaceholderProps) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t(titleKey)} />
            <section className="bg-gradient-to-b from-ctm-sky via-ctm-sky-soft/40 to-white px-4 pt-16 pb-24 text-center">
                <div className="mx-auto flex max-w-2xl flex-col items-center gap-4">
                    <h1 className="text-4xl font-black tracking-tight text-ctm-navy sm:text-5xl">
                        {t(titleKey)}
                    </h1>
                    <p className="font-lato text-lg text-blue-950/80 italic">
                        {t('common.placeholder.title')}
                    </p>
                    <TaskLink task={task} />
                </div>
            </section>
        </>
    );
}

export function TaskLink({ task }: { task: string }) {
    const { t } = useTranslation();

    return (
        <a
            href={taskUrl(task)}
            target="_blank"
            rel="noreferrer"
            className="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-blue-700"
        >
            <IconHammer className="size-4" />
            {t('common.placeholder.view_task', { id: task })}
        </a>
    );
}
