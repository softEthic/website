import { Head, router } from '@inertiajs/react';
import { IconArchive, IconMail, IconMailOpened } from '@tabler/icons-react';
import { useState } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { useTranslation } from '@/lib/i18n';
import admin from '@/routes/admin';
import messageActions from '@/routes/admin/messages';
import type { Paginated } from '@/types';

type ContactMessage = {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    isRead: boolean;
    archivedAt: string | null;
    createdAt: string | null;
};

type MessageTab = 'new' | 'read' | 'archived';

type MessagesProps = {
    messages: Paginated<ContactMessage>;
    tab: MessageTab;
};

export default function Messages({ messages, tab }: MessagesProps) {
    const { t, locale } = useTranslation();

    const [selectedMessage, setSelectedMessage] =
        useState<ContactMessage | null>(null);

    const date = new Intl.DateTimeFormat(locale, {
        dateStyle: 'medium',
        timeStyle: 'short',
    });

    function changeTab(value: string[]) {
        const selectedTab = value[0];

        if (
            selectedTab !== 'new' &&
            selectedTab !== 'read' &&
            selectedTab !== 'archived'
        ) {
            return;
        }

        router.get(
            admin.messages.url(),
            { tab: selectedTab },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }

    return (
        <>
            <Head title={t('nav.admin.messages')} />

            <div className="flex flex-col gap-6">
                <div className="flex flex-col gap-1">
                    <h2 className="text-xl font-semibold">
                        {t('nav.admin.messages')}
                    </h2>

                    <p className="text-sm text-muted-foreground">
                        {t('admin.messages.description')}
                    </p>
                </div>

                <ToggleGroup
                    value={[tab]}
                    onValueChange={changeTab}
                    variant="outline"
                    spacing={1}
                >
                    <ToggleGroupItem value="new">
                        <IconMail />
                        {t('admin.messages.tabs.new')}
                    </ToggleGroupItem>

                    <ToggleGroupItem value="read">
                        <IconMailOpened />
                        {t('admin.messages.tabs.read')}
                    </ToggleGroupItem>

                    <ToggleGroupItem value="archived">
                        <IconArchive />
                        {t('admin.messages.tabs.archived')}
                    </ToggleGroupItem>
                </ToggleGroup>

                <div className="rounded-lg border">
                    {messages.data.length === 0 ? (
                        <p className="p-6 text-center text-sm text-muted-foreground">
                            {t('admin.messages.empty')}
                        </p>
                    ) : (
                        <div className="divide-y">
                            {messages.data.map((message) => (
                                <button
                                    key={message.id}
                                    type="button"
                                    onClick={() => setSelectedMessage(message)}
                                    className="flex w-full flex-col gap-2 p-4 text-left transition-colors hover:bg-muted/50 sm:flex-row sm:items-center sm:justify-between"
                                >
                                    <div className="flex min-w-0 flex-col gap-1">
                                        <div className="flex items-center gap-2">
                                            <span className="truncate font-medium">
                                                {message.name}
                                            </span>

                                            {!message.isRead && (
                                                <Badge>
                                                    {t(
                                                        'admin.messages.tabs.new',
                                                    )}
                                                </Badge>
                                            )}
                                        </div>

                                        <span className="truncate text-sm font-medium">
                                            {message.subject}
                                        </span>

                                        <span className="truncate text-sm text-muted-foreground">
                                            {message.message}
                                        </span>
                                    </div>

                                    <span className="shrink-0 text-xs text-muted-foreground">
                                        {message.createdAt
                                            ? date.format(
                                                  new Date(message.createdAt),
                                              )
                                            : ''}
                                    </span>
                                </button>
                            ))}
                        </div>
                    )}
                </div>
            </div>

            <Sheet
                open={selectedMessage !== null}
                onOpenChange={(isOpen) => {
                    if (!isOpen) {
                        setSelectedMessage(null);
                    }
                }}
            >
                <SheetContent className="w-full overflow-y-auto sm:max-w-lg">
                    {selectedMessage && (
                        <>
                            <SheetHeader>
                                <SheetTitle>
                                    {selectedMessage.subject}
                                </SheetTitle>

                                <SheetDescription>
                                    {t('admin.messages.sender')}:{' '}
                                    {selectedMessage.name}
                                </SheetDescription>
                            </SheetHeader>

                            <div className="flex flex-col gap-5 px-4">
                                <div className="flex flex-col gap-1">
                                    <span className="text-sm font-medium">
                                        {t('admin.messages.email')}
                                    </span>

                                    <a
                                        href={`mailto:${selectedMessage.email}`}
                                        className="text-sm text-primary underline underline-offset-4"
                                    >
                                        {selectedMessage.email}
                                    </a>
                                </div>

                                <div className="flex flex-col gap-1">
                                    <span className="text-sm font-medium">
                                        {t('admin.messages.received')}
                                    </span>

                                    <span className="text-sm text-muted-foreground">
                                        {selectedMessage.createdAt
                                            ? date.format(
                                                  new Date(
                                                      selectedMessage.createdAt,
                                                  ),
                                              )
                                            : '—'}
                                    </span>
                                </div>

                                <div className="flex flex-col gap-2">
                                    <span className="text-sm font-medium">
                                        {t('admin.messages.message')}
                                    </span>

                                    <p className="rounded-lg bg-muted p-4 text-sm whitespace-pre-wrap">
                                        {selectedMessage.message}
                                    </p>
                                </div>
                            </div>

                            <SheetFooter className="flex-row flex-wrap justify-end gap-2">
                                {!selectedMessage.isRead && (
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() =>
                                            router.post(
                                                messageActions.read.url(
                                                    selectedMessage.id,
                                                ),
                                                {},
                                                {
                                                    preserveScroll: true,
                                                    onSuccess: () =>
                                                        setSelectedMessage(
                                                            null,
                                                        ),
                                                },
                                            )
                                        }
                                    >
                                        {t('admin.messages.mark_read')}
                                    </Button>
                                )}

                                {selectedMessage.isRead && (
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() =>
                                            router.post(
                                                messageActions.unread.url(
                                                    selectedMessage.id,
                                                ),
                                                {},
                                                {
                                                    preserveScroll: true,
                                                    onSuccess: () =>
                                                        setSelectedMessage(
                                                            null,
                                                        ),
                                                },
                                            )
                                        }
                                    >
                                        {t('admin.messages.mark_unread')}
                                    </Button>
                                )}

                                {tab !== 'archived' && (
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() =>
                                            router.post(
                                                messageActions.archive.url(
                                                    selectedMessage.id,
                                                ),
                                                {},
                                                {
                                                    preserveScroll: true,
                                                    onSuccess: () =>
                                                        setSelectedMessage(
                                                            null,
                                                        ),
                                                },
                                            )
                                        }
                                    >
                                        {t('admin.messages.archive')}
                                    </Button>
                                )}

                                <a
                                    href={`mailto:${selectedMessage.email}?subject=${encodeURIComponent(`Re: ${selectedMessage.subject}`)}`}
                                    className="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                                >
                                    {t('admin.messages.reply')}
                                </a>

                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => setSelectedMessage(null)}
                                >
                                    Close
                                </Button>
                            </SheetFooter>
                        </>
                    )}
                </SheetContent>
            </Sheet>
        </>
    );
}
