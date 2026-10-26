import { router, usePage } from '@inertiajs/react';
import { IconPlus } from '@tabler/icons-react';
import { SortableTable } from '@/components/app/cms/sortable-table';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Empty, EmptyDescription, EmptyHeader } from '@/components/ui/empty';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import type { CmsListScreen } from '@/types';

type ListScreenProps = {
    documentKey: string;
    path: string;
    title: string;
    screen: CmsListScreen;
};

/**
 * A list's items: open, reorder, show/hide, remove, and add new ones.
 * Limits come from the schema and are enforced on the server.
 */
export function ListScreen({
    documentKey,
    path,
    title,
    screen,
}: ListScreenProps) {
    const { t } = useTranslation();
    const { errors } = usePage().props as { errors: Record<string, string> };
    const isFull = screen.max !== null && screen.items.length >= screen.max;
    const route = { cmsDocument: documentKey, path };

    const limits =
        screen.min !== null && screen.max !== null
            ? t('admin.content.list_limits', {
                  min: screen.min,
                  max: screen.max,
              })
            : screen.max !== null
              ? t('admin.content.list_max', { max: screen.max })
              : screen.min !== null
                ? t('admin.content.list_min', { min: screen.min })
                : null;

    return (
        <Card>
            <CardHeader>
                <CardTitle>{title}</CardTitle>
                {limits && <CardDescription>{limits}</CardDescription>}
                <CardAction>
                    <Button
                        disabled={isFull}
                        onClick={() =>
                            router.post(content.items.store.url(route))
                        }
                    >
                        <IconPlus data-icon="inline-start" />
                        {t('admin.content.add_item')}
                    </Button>
                </CardAction>
            </CardHeader>
            <CardContent className="flex flex-col gap-4">
                {errors.items && (
                    <Alert variant="destructive">
                        <AlertDescription>{errors.items}</AlertDescription>
                    </Alert>
                )}
                {screen.items.length === 0 ? (
                    <Empty className="border border-dashed">
                        <EmptyHeader>
                            <EmptyDescription>
                                {t('admin.content.empty_list')}
                            </EmptyDescription>
                        </EmptyHeader>
                    </Empty>
                ) : (
                    <SortableTable
                        nameLabel={t('admin.content.name')}
                        rows={screen.items.map((item) => ({
                            ...item,
                            href: content.show.url({
                                cmsDocument: documentKey,
                                path: item.path,
                            }),
                        }))}
                        onChange={(rows) =>
                            router
                                .optimistic<{ screen: CmsListScreen }>(
                                    (props) => ({
                                        screen: {
                                            ...props.screen,
                                            items: rows.map((row) => ({
                                                key: row.key,
                                                label: row.label,
                                                path: `${path}/${row.key}`,
                                                hidden: row.hidden,
                                            })),
                                        },
                                    }),
                                )
                                .put(
                                    content.update.url(route),
                                    {
                                        items: rows.map((row) => ({
                                            key: row.key,
                                            hidden: row.hidden,
                                        })),
                                    },
                                    { preserveScroll: true },
                                )
                        }
                        onRemove={(row) =>
                            router.delete(
                                content.items.destroy.url({
                                    cmsDocument: documentKey,
                                    path: `${path}/${row.key}`,
                                }),
                                { preserveScroll: true },
                            )
                        }
                    />
                )}
            </CardContent>
        </Card>
    );
}
