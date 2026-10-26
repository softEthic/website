import { Markdown } from '@tiptap/markdown';
import { EditorContent, useEditor, useEditorState } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import {
    IconBlockquote,
    IconBold,
    IconH2,
    IconH3,
    IconItalic,
    IconLink,
    IconList,
    IconListNumbers,
    IconStrikethrough,
} from '@tabler/icons-react';
import type { ComponentType } from 'react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { Separator } from '@/components/ui/separator';
import { Toggle } from '@/components/ui/toggle';
import { useTranslation } from '@/lib/i18n';

type MarkdownEditorProps = {
    id: string;
    lang: string;
    label: string;
    value: string;
    invalid: boolean;
    onChange: (markdown: string) => void;
    onBlur: () => void;
};

/**
 * Rich-text editor (Tiptap) that reads and writes Markdown, so stored content
 * stays Markdown and the site keeps rendering it safely with Str::markdown.
 * Only the formatting the site supports is offered.
 */
export function MarkdownEditor({
    id,
    lang,
    label,
    value,
    invalid,
    onChange,
    onBlur,
}: MarkdownEditorProps) {
    const editor = useEditor({
        extensions: [
            StarterKit.configure({
                heading: { levels: [2, 3] },
                code: false,
                codeBlock: false,
                underline: false,
                link: { openOnClick: false, autolink: true },
            }),
            Markdown,
        ],
        content: value,
        contentType: 'markdown',
        immediatelyRender: false,
        editorProps: {
            attributes: {
                id,
                lang,
                role: 'textbox',
                'aria-multiline': 'true',
                'aria-label': label,
                'aria-invalid': String(invalid),
                class: 'min-h-40 px-3 py-2 outline-none [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-2 [&_blockquote]:pl-3 [&_blockquote]:text-muted-foreground [&_h2]:text-lg [&_h2]:font-semibold [&_h3]:font-semibold [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-1.5 [&_ul]:list-disc [&_ul]:pl-5',
            },
        },
        onUpdate: ({ editor: current }) => onChange(current.getMarkdown()),
        onBlur,
    });

    const state = useEditorState({
        editor,
        selector: ({ editor: current }) => ({
            bold: current?.isActive('bold') ?? false,
            italic: current?.isActive('italic') ?? false,
            strike: current?.isActive('strike') ?? false,
            h2: current?.isActive('heading', { level: 2 }) ?? false,
            h3: current?.isActive('heading', { level: 3 }) ?? false,
            bulletList: current?.isActive('bulletList') ?? false,
            orderedList: current?.isActive('orderedList') ?? false,
            blockquote: current?.isActive('blockquote') ?? false,
            link: current?.isActive('link') ?? false,
        }),
    });

    if (!editor || !state) {
        return null;
    }

    const chain = () => editor.chain().focus();

    return (
        <div
            data-invalid={invalid}
            className="rounded-lg border border-input focus-within:border-ring focus-within:ring-3 focus-within:ring-ring/50 data-[invalid=true]:border-destructive"
        >
            <div className="flex flex-wrap items-center gap-0.5 border-b p-1">
                <Tool
                    icon={IconBold}
                    labelKey="bold"
                    pressed={state.bold}
                    onPress={() => chain().toggleBold().run()}
                />
                <Tool
                    icon={IconItalic}
                    labelKey="italic"
                    pressed={state.italic}
                    onPress={() => chain().toggleItalic().run()}
                />
                <Tool
                    icon={IconStrikethrough}
                    labelKey="strike"
                    pressed={state.strike}
                    onPress={() => chain().toggleStrike().run()}
                />
                <Separator orientation="vertical" className="mx-1 h-5" />
                <Tool
                    icon={IconH2}
                    labelKey="heading2"
                    pressed={state.h2}
                    onPress={() => chain().toggleHeading({ level: 2 }).run()}
                />
                <Tool
                    icon={IconH3}
                    labelKey="heading3"
                    pressed={state.h3}
                    onPress={() => chain().toggleHeading({ level: 3 }).run()}
                />
                <Separator orientation="vertical" className="mx-1 h-5" />
                <Tool
                    icon={IconList}
                    labelKey="bullet_list"
                    pressed={state.bulletList}
                    onPress={() => chain().toggleBulletList().run()}
                />
                <Tool
                    icon={IconListNumbers}
                    labelKey="ordered_list"
                    pressed={state.orderedList}
                    onPress={() => chain().toggleOrderedList().run()}
                />
                <Tool
                    icon={IconBlockquote}
                    labelKey="quote"
                    pressed={state.blockquote}
                    onPress={() => chain().toggleBlockquote().run()}
                />
                <Separator orientation="vertical" className="mx-1 h-5" />
                <LinkTool
                    active={state.link}
                    currentHref={
                        (editor.getAttributes('link').href as
                            | string
                            | undefined) ?? ''
                    }
                    onApply={(href) =>
                        href
                            ? chain()
                                  .extendMarkRange('link')
                                  .setLink({ href })
                                  .run()
                            : chain().extendMarkRange('link').unsetLink().run()
                    }
                />
            </div>
            <EditorContent editor={editor} />
        </div>
    );
}

function Tool({
    icon: Icon,
    labelKey,
    pressed,
    onPress,
}: {
    icon: ComponentType;
    labelKey: string;
    pressed: boolean;
    onPress: () => void;
}) {
    const { t } = useTranslation();

    return (
        <Toggle
            size="sm"
            pressed={pressed}
            onPressedChange={onPress}
            aria-label={t(`admin.content.editor.${labelKey}`)}
        >
            <Icon />
        </Toggle>
    );
}

function LinkTool({
    active,
    currentHref,
    onApply,
}: {
    active: boolean;
    currentHref: string;
    onApply: (href: string) => void;
}) {
    const { t } = useTranslation();
    const [open, setOpen] = useState(false);
    const [href, setHref] = useState('');

    return (
        <Popover
            open={open}
            onOpenChange={(next) => {
                setOpen(next);
                if (next) {
                    setHref(currentHref);
                }
            }}
        >
            <PopoverTrigger
                render={
                    <Toggle
                        size="sm"
                        pressed={active}
                        aria-label={t('admin.content.editor.link')}
                    />
                }
            >
                <IconLink />
            </PopoverTrigger>
            <PopoverContent className="flex w-80 flex-col gap-2">
                <form
                    className="flex gap-2"
                    onSubmit={(event) => {
                        event.preventDefault();
                        onApply(href.trim());
                        setOpen(false);
                    }}
                >
                    <Input
                        type="url"
                        value={href}
                        placeholder="https://"
                        onChange={(event) => setHref(event.target.value)}
                        aria-label={t('admin.content.editor.link_url')}
                    />
                    <Button type="submit" size="sm">
                        {t('admin.content.editor.apply')}
                    </Button>
                </form>
                {active && (
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() => {
                            onApply('');
                            setOpen(false);
                        }}
                    >
                        {t('admin.content.editor.remove_link')}
                    </Button>
                )}
            </PopoverContent>
        </Popover>
    );
}
