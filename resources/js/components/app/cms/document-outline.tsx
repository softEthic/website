import { Link } from '@inertiajs/react';
import { IconChevronRight, IconEyeOff } from '@tabler/icons-react';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import { Button } from '@/components/ui/button';
import { useTranslation } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import content from '@/routes/admin/content';
import type { CmsTreeNode } from '@/types';

type DocumentOutlineProps = {
    documentKey: string;
    documentLabel: string;
    tree: CmsTreeNode[];
    /** Path of the open screen, to highlight it and expand its parents. */
    activePath: string;
};

/**
 * The document's sections, groups, lists and items as a tree of links.
 */
export function DocumentOutline({
    documentKey,
    documentLabel,
    tree,
    activePath,
}: DocumentOutlineProps) {
    return (
        <nav className="flex flex-col gap-0.5 text-sm">
            <OutlineLink
                documentKey={documentKey}
                path=""
                label={documentLabel}
                active={activePath === ''}
                hidden={false}
            />
            <OutlineNodes
                documentKey={documentKey}
                nodes={tree}
                activePath={activePath}
            />
        </nav>
    );
}

function OutlineNodes({
    documentKey,
    nodes,
    activePath,
}: {
    documentKey: string;
    nodes: CmsTreeNode[];
    activePath: string;
}) {
    const { t } = useTranslation();

    return (
        <ul className="flex flex-col gap-0.5 border-l pl-2">
            {nodes.map((node) => {
                const isOnPath =
                    activePath === node.path ||
                    activePath.startsWith(`${node.path}/`);

                if (node.children.length === 0) {
                    return (
                        <li key={node.path}>
                            <OutlineLink
                                documentKey={documentKey}
                                path={node.path}
                                label={node.label}
                                active={activePath === node.path}
                                hidden={node.hidden}
                            />
                        </li>
                    );
                }

                return (
                    <li key={node.path}>
                        <Collapsible defaultOpen={isOnPath}>
                            <div className="flex items-center">
                                <CollapsibleTrigger
                                    render={
                                        <Button
                                            variant="ghost"
                                            size="icon-xs"
                                            className="group/trigger"
                                            aria-label={`${t('admin.content.outline')}: ${node.label}`}
                                        />
                                    }
                                >
                                    <IconChevronRight className="transition-transform group-data-panel-open/trigger:rotate-90" />
                                </CollapsibleTrigger>
                                <OutlineLink
                                    documentKey={documentKey}
                                    path={node.path}
                                    label={node.label}
                                    active={activePath === node.path}
                                    hidden={node.hidden}
                                />
                            </div>
                            <CollapsibleContent className="pl-3">
                                <OutlineNodes
                                    documentKey={documentKey}
                                    nodes={node.children}
                                    activePath={activePath}
                                />
                            </CollapsibleContent>
                        </Collapsible>
                    </li>
                );
            })}
        </ul>
    );
}

function OutlineLink({
    documentKey,
    path,
    label,
    active,
    hidden,
}: {
    documentKey: string;
    path: string;
    label: string;
    active: boolean;
    hidden: boolean;
}) {
    const { t } = useTranslation();

    return (
        <Link
            href={content.show.url({ cmsDocument: documentKey, path })}
            aria-current={active ? 'page' : undefined}
            className={cn(
                'flex min-w-0 flex-1 items-center gap-1.5 rounded-md px-2 py-1 hover:bg-muted',
                active && 'bg-muted font-medium',
                hidden && 'text-muted-foreground',
            )}
        >
            <span className="truncate">{label}</span>
            {hidden && (
                <IconEyeOff
                    className="size-3.5 shrink-0"
                    aria-label={t('admin.content.hidden')}
                />
            )}
        </Link>
    );
}
