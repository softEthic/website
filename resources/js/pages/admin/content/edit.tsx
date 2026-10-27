import { Head, setLayoutProps } from '@inertiajs/react';
import { IconListTree } from '@tabler/icons-react';
import { useState } from 'react';
import { DocumentOutline } from '@/components/app/cms/document-outline';
import { EditorHeader } from '@/components/app/cms/editor-header';
import { FormScreen } from '@/components/app/cms/form-screen';
import { ListScreen } from '@/components/app/cms/list-screen';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useTranslation } from '@/lib/i18n';
import type { CmsEditorLayout, CmsEditorProps } from '@/types';

const LAYOUT_COOKIE = 'cms_editor_layout';

/**
 * The website content editor (ADM-CMS-02). The URL picks the screen: the
 * document, a section, a list, a list item or one field. Two layouts: with
 * the document outline beside the screen, or focused on the screen alone.
 */
export default function Edit(props: CmsEditorProps) {
    const { t } = useTranslation();
    const [layout, setLayout] = useState<CmsEditorLayout>(props.layout);
    const { document, path, screen, breadcrumbs } = props;

    setLayoutProps({ breadcrumbs: [{ label: document.label }] });

    function changeLayout(next: CmsEditorLayout) {
        setLayout(next);
        window.document.cookie = `${LAYOUT_COOKIE}=${next}; path=/; max-age=31536000; samesite=lax`;
    }

    const outline = (
        <DocumentOutline
            documentKey={document.key}
            documentLabel={document.label}
            tree={props.tree}
            activePath={path}
        />
    );

    const body =
        screen.kind === 'list' ? (
            <ListScreen
                key={`${path}:${document.version}`}
                documentKey={document.key}
                path={path}
                title={breadcrumbs[breadcrumbs.length - 1].label}
                screen={screen}
            />
        ) : (
            <FormScreen
                key={`${path}:${document.version}`}
                documentKey={document.key}
                path={path}
                screen={screen}
            />
        );

    return (
        <>
            <Head title={`${document.label} · ${t('admin.content.title')}`} />
            <div className="flex flex-col gap-6">
                <EditorHeader
                    document={document}
                    breadcrumbs={breadcrumbs}
                    problems={props.problems}
                    layout={layout}
                    onLayoutChange={changeLayout}
                />

                {layout === 'tree' ? (
                    <div className="grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
                        <aside className="hidden lg:block">
                            <Card size="sm" className="sticky top-4">
                                <CardContent>{outline}</CardContent>
                            </Card>
                        </aside>
                        <div className="flex flex-col gap-4">
                            <Sheet>
                                <SheetTrigger
                                    render={
                                        <Button
                                            variant="outline"
                                            className="self-start lg:hidden"
                                        />
                                    }
                                >
                                    <IconListTree data-icon="inline-start" />
                                    {t('admin.content.outline')}
                                </SheetTrigger>
                                <SheetContent side="left">
                                    <SheetHeader>
                                        <SheetTitle>
                                            {t('admin.content.outline')}
                                        </SheetTitle>
                                    </SheetHeader>
                                    <div className="overflow-y-auto px-4 pb-4">
                                        {outline}
                                    </div>
                                </SheetContent>
                            </Sheet>
                            {body}
                        </div>
                    </div>
                ) : (
                    <div className="mx-auto w-full max-w-3xl">{body}</div>
                )}
            </div>
        </>
    );
}
