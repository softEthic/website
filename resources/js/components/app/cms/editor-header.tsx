import { Link, router, usePage } from '@inertiajs/react';
import {
    IconAlertTriangle,
    IconExternalLink,
    IconLayoutSidebarLeftExpand,
    IconLayoutNavbar,
} from '@tabler/icons-react';
import { Fragment, useState } from 'react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/components/ui/breadcrumb';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import type { CmsEditorLayout, CmsEditorProps } from '@/types';

type EditorHeaderProps = Pick<
    CmsEditorProps,
    'document' | 'breadcrumbs' | 'problems'
> & {
    layout: CmsEditorLayout;
    onLayoutChange: (layout: CmsEditorLayout) => void;
};

/**
 * Where you are in the document, its publish status, and the document-wide
 * actions: layout switch, preview, discard and publish (ADM-CMS-03).
 */
export function EditorHeader({
    document,
    breadcrumbs,
    problems,
    layout,
    onLayoutChange,
}: EditorHeaderProps) {
    const { t } = useTranslation();
    const page = usePage();
    const errors = page.props.errors as Record<string, string>;
    const [publishing, setPublishing] = useState(false);
    const route = { cmsDocument: document.key };

    return (
        <div className="flex flex-col gap-4">
            <div className="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                <div className="flex min-w-0 flex-col gap-1.5">
                    <Breadcrumb>
                        <BreadcrumbList>
                            <BreadcrumbItem>
                                <BreadcrumbLink
                                    render={<Link href={content.index.url()} />}
                                >
                                    {t('admin.content.title')}
                                </BreadcrumbLink>
                            </BreadcrumbItem>
                            {breadcrumbs.map((crumb, index) => (
                                <Fragment key={crumb.path}>
                                    <BreadcrumbSeparator />
                                    <BreadcrumbItem>
                                        {index === breadcrumbs.length - 1 ? (
                                            <BreadcrumbPage>
                                                {crumb.label}
                                            </BreadcrumbPage>
                                        ) : (
                                            <BreadcrumbLink
                                                render={
                                                    <Link
                                                        href={content.show.url({
                                                            cmsDocument:
                                                                document.key,
                                                            path: crumb.path,
                                                        })}
                                                    />
                                                }
                                            >
                                                {crumb.label}
                                            </BreadcrumbLink>
                                        )}
                                    </BreadcrumbItem>
                                </Fragment>
                            ))}
                        </BreadcrumbList>
                    </Breadcrumb>
                    <div className="flex flex-wrap items-center gap-2">
                        <h2 className="truncate text-xl font-semibold">
                            {breadcrumbs[breadcrumbs.length - 1].label}
                        </h2>
                        <Badge
                            variant={
                                document.hasDraftChanges
                                    ? 'default'
                                    : 'secondary'
                            }
                        >
                            {document.hasDraftChanges
                                ? t('admin.content.draft_changes')
                                : t('admin.content.up_to_date')}
                        </Badge>
                    </div>
                </div>

                <div className="flex flex-wrap items-center gap-2">
                    <ToggleGroup
                        variant="outline"
                        size="sm"
                        value={[layout]}
                        onValueChange={(value) => {
                            if (value[0]) {
                                onLayoutChange(value[0] as CmsEditorLayout);
                            }
                        }}
                        aria-label={t('admin.content.layout.label')}
                    >
                        <ToggleGroupItem
                            value="tree"
                            aria-label={t('admin.content.layout.tree')}
                        >
                            <IconLayoutSidebarLeftExpand />
                        </ToggleGroupItem>
                        <ToggleGroupItem
                            value="focused"
                            aria-label={t('admin.content.layout.focused')}
                        >
                            <IconLayoutNavbar />
                        </ToggleGroupItem>
                    </ToggleGroup>
                    <Button
                        variant="outline"
                        render={
                            <a
                                href={content.preview.url(route)}
                                target="_blank"
                                rel="noreferrer"
                            />
                        }
                    >
                        {t('admin.content.preview')}
                        <IconExternalLink data-icon="inline-end" />
                    </Button>
                    {document.hasDraftChanges && (
                        <AlertDialog>
                            <AlertDialogTrigger
                                render={<Button variant="ghost" />}
                            >
                                {t('admin.content.discard')}
                            </AlertDialogTrigger>
                            <AlertDialogContent>
                                <AlertDialogHeader>
                                    <AlertDialogTitle>
                                        {t('admin.content.discard_confirm')}
                                    </AlertDialogTitle>
                                </AlertDialogHeader>
                                <AlertDialogFooter>
                                    <AlertDialogCancel>
                                        {t('admin.content.cancel')}
                                    </AlertDialogCancel>
                                    <AlertDialogAction
                                        variant="destructive"
                                        onClick={() =>
                                            router.post(
                                                content.discard.url(route),
                                            )
                                        }
                                    >
                                        {t('admin.content.discard')}
                                    </AlertDialogAction>
                                </AlertDialogFooter>
                            </AlertDialogContent>
                        </AlertDialog>
                    )}
                    <Button
                        disabled={
                            !document.hasDraftChanges ||
                            problems.length > 0 ||
                            publishing
                        }
                        onClick={() =>
                            router.post(content.publish.url(route), undefined, {
                                preserveScroll: true,
                                onStart: () => setPublishing(true),
                                onFinish: () => setPublishing(false),
                            })
                        }
                    >
                        {publishing && <Spinner data-icon="inline-start" />}
                        {publishing
                            ? t('admin.content.publishing')
                            : t('admin.content.publish')}
                    </Button>
                </div>
            </div>

            {page.flash.status && (
                <Alert>
                    <AlertDescription>{page.flash.status}</AlertDescription>
                </Alert>
            )}

            {errors.publish && (
                <Alert variant="destructive">
                    <AlertDescription>{errors.publish}</AlertDescription>
                </Alert>
            )}

            {problems.length > 0 && (
                <Alert>
                    <IconAlertTriangle />
                    <AlertTitle>{t('admin.content.problems')}</AlertTitle>
                    <AlertDescription>
                        <ul className="flex flex-col gap-1">
                            {problems.map((problem) => (
                                <li key={`${problem.path}-${problem.message}`}>
                                    <Link
                                        href={content.show.url({
                                            cmsDocument: document.key,
                                            path: problem.path,
                                        })}
                                        className="font-medium underline underline-offset-4"
                                    >
                                        {problem.label}
                                    </Link>
                                    : {problem.message}
                                </li>
                            ))}
                        </ul>
                    </AlertDescription>
                </Alert>
            )}
        </div>
    );
}
