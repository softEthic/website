import { Head, Link, router } from '@inertiajs/react';
import {
    MediaSection,
    type MediaLibraryItem,
} from '@/components/app/cms/media-section';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useTranslation } from '@/lib/i18n';
import content from '@/routes/admin/content';
import type { CmsDocumentSummary } from '@/types';

type IndexProps = {
    section: 'pages' | 'media';
    mediaType: 'image' | 'video' | 'embed' | null;
    documents: CmsDocumentSummary[];
    media: { data: MediaLibraryItem[] } | null;
};

/**
 * Website content in two tabs: every CMS page and global with what is
 * published and what is waiting (ADM-CMS-01), and the media library
 * (ADM-MEDIA-01).
 */
export default function Index({
    section,
    mediaType,
    documents,
    media,
}: IndexProps) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('admin.content.title')} />
            <div className="flex flex-col gap-6">
                <div className="flex flex-col gap-1">
                    <h2 className="text-xl font-semibold">
                        {t('admin.content.title')}
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        {t('admin.content.description')}
                    </p>
                </div>
                <Tabs
                    value={section}
                    onValueChange={(value) =>
                        router.get(
                            content.index.url({
                                query: {
                                    section:
                                        value === 'media' ? 'media' : undefined,
                                },
                            }),
                            {},
                            { preserveState: true, replace: true },
                        )
                    }
                >
                    <TabsList>
                        <TabsTrigger value="pages">
                            {t('admin.content.tabs_pages')}
                        </TabsTrigger>
                        <TabsTrigger value="media">
                            {t('admin.content.tabs_media')}
                        </TabsTrigger>
                    </TabsList>
                    <TabsContent value="pages" className="flex flex-col gap-6">
                        <DocumentTable
                            title={t('admin.content.pages')}
                            documents={documents.filter(
                                (doc) => doc.kind === 'page',
                            )}
                        />
                        <DocumentTable
                            title={t('admin.content.globals')}
                            documents={documents.filter(
                                (doc) => doc.kind === 'global',
                            )}
                        />
                    </TabsContent>
                    <TabsContent value="media">
                        {media && (
                            <MediaSection
                                items={media.data}
                                filter={mediaType ?? 'all'}
                            />
                        )}
                    </TabsContent>
                </Tabs>
            </div>
        </>
    );
}

function DocumentTable({
    title,
    documents,
}: {
    title: string;
    documents: CmsDocumentSummary[];
}) {
    const { t, locale } = useTranslation();
    const dateFormat = new Intl.DateTimeFormat(locale, {
        dateStyle: 'medium',
        timeStyle: 'short',
    });

    return (
        <Card>
            <CardHeader>
                <CardTitle>{title}</CardTitle>
                <CardDescription>
                    {t('admin.content.items_count', {
                        count: documents.length,
                    })}
                </CardDescription>
            </CardHeader>
            <CardContent>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{t('admin.content.name')}</TableHead>
                            <TableHead className="hidden sm:table-cell">
                                {t('admin.content.published')}
                            </TableHead>
                            <TableHead className="text-right">
                                {t('admin.content.status')}
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {documents.map((document) => {
                            const href = content.show.url({
                                cmsDocument: document.key,
                            });

                            return (
                                <TableRow
                                    key={document.key}
                                    className="cursor-pointer"
                                    onClick={() => router.visit(href)}
                                >
                                    <TableCell className="font-medium">
                                        <Link
                                            href={href}
                                            className="hover:underline"
                                            onClick={(event) =>
                                                event.stopPropagation()
                                            }
                                        >
                                            {document.label}
                                        </Link>
                                    </TableCell>
                                    <TableCell className="hidden text-muted-foreground sm:table-cell">
                                        {document.publishedAt
                                            ? t('admin.content.published_on', {
                                                  date: dateFormat.format(
                                                      new Date(
                                                          document.publishedAt,
                                                      ),
                                                  ),
                                                  name:
                                                      document.publishedBy ??
                                                      '—',
                                              })
                                            : t(
                                                  'admin.content.never_published',
                                              )}
                                    </TableCell>
                                    <TableCell className="text-right">
                                        <Badge
                                            variant={
                                                document.hasDraftChanges
                                                    ? 'default'
                                                    : 'secondary'
                                            }
                                        >
                                            {document.hasDraftChanges
                                                ? t(
                                                      'admin.content.draft_changes',
                                                  )
                                                : t('admin.content.up_to_date')}
                                        </Badge>
                                    </TableCell>
                                </TableRow>
                            );
                        })}
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    );
}
