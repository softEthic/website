import {
    closestCenter,
    DndContext,
    KeyboardSensor,
    MouseSensor,
    TouchSensor,
    useSensor,
    useSensors,
    type DragEndEvent,
} from '@dnd-kit/core';
import { restrictToVerticalAxis } from '@dnd-kit/modifiers';
import {
    arrayMove,
    SortableContext,
    sortableKeyboardCoordinates,
    useSortable,
    verticalListSortingStrategy,
} from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';
import { Link, router } from '@inertiajs/react';
import { IconGripVertical, IconTrash } from '@tabler/icons-react';
import { useId, useState } from 'react';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Switch } from '@/components/ui/switch';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useTranslation } from '@/lib/i18n';

export type SortableRow = {
    key: string;
    label: string;
    href: string;
    hidden: boolean;
};

type SortableTableProps = {
    nameLabel: string;
    rows: SortableRow[];
    /** Called with every row in its new order or visibility. */
    onChange: (rows: SortableRow[]) => void;
    /** Shows a remove button (with confirmation) when given. */
    onRemove?: (row: SortableRow) => void;
};

/**
 * Sections or list items: drag (or use the keyboard on the handle) to
 * reorder, switch to show/hide, click a row to open it.
 */
export function SortableTable({
    nameLabel,
    rows,
    onChange,
    onRemove,
}: SortableTableProps) {
    const { t } = useTranslation();
    const dndId = useId();
    const [removing, setRemoving] = useState<SortableRow | null>(null);
    const sensors = useSensors(
        useSensor(MouseSensor, { activationConstraint: { distance: 4 } }),
        useSensor(TouchSensor, {
            activationConstraint: { delay: 150, tolerance: 5 },
        }),
        useSensor(KeyboardSensor, {
            coordinateGetter: sortableKeyboardCoordinates,
        }),
    );

    function handleDragEnd({ active, over }: DragEndEvent) {
        if (!over || active.id === over.id) {
            return;
        }

        const from = rows.findIndex((row) => row.key === active.id);
        const to = rows.findIndex((row) => row.key === over.id);

        onChange(arrayMove(rows, from, to));
    }

    return (
        <>
            <div className="overflow-hidden rounded-lg border">
                <DndContext
                    id={dndId}
                    sensors={sensors}
                    collisionDetection={closestCenter}
                    modifiers={[restrictToVerticalAxis]}
                    onDragEnd={handleDragEnd}
                >
                    <Table>
                        <TableHeader className="bg-muted">
                            <TableRow>
                                <TableHead className="w-10">
                                    <span className="sr-only">
                                        {t('admin.content.reorder')}
                                    </span>
                                </TableHead>
                                <TableHead>{nameLabel}</TableHead>
                                <TableHead className="w-24">
                                    {t('admin.content.visible')}
                                </TableHead>
                                {onRemove && (
                                    <TableHead className="w-12">
                                        <span className="sr-only">
                                            {t('admin.content.remove_item')}
                                        </span>
                                    </TableHead>
                                )}
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <SortableContext
                                items={rows.map((row) => row.key)}
                                strategy={verticalListSortingStrategy}
                            >
                                {rows.map((row) => (
                                    <SortableTableRow
                                        key={row.key}
                                        row={row}
                                        onToggle={(visible) =>
                                            onChange(
                                                rows.map((other) =>
                                                    other.key === row.key
                                                        ? {
                                                              ...other,
                                                              hidden: !visible,
                                                          }
                                                        : other,
                                                ),
                                            )
                                        }
                                        onRemove={
                                            onRemove
                                                ? () => setRemoving(row)
                                                : undefined
                                        }
                                    />
                                ))}
                            </SortableContext>
                        </TableBody>
                    </Table>
                </DndContext>
            </div>
            {onRemove && (
                <AlertDialog
                    open={removing !== null}
                    onOpenChange={(open) => !open && setRemoving(null)}
                >
                    <AlertDialogContent>
                        <AlertDialogHeader>
                            <AlertDialogTitle>
                                {t('admin.content.remove_confirm')}
                            </AlertDialogTitle>
                        </AlertDialogHeader>
                        <AlertDialogFooter>
                            <AlertDialogCancel>
                                {t('admin.content.cancel')}
                            </AlertDialogCancel>
                            <AlertDialogAction
                                variant="destructive"
                                onClick={() => {
                                    if (removing) {
                                        onRemove(removing);
                                    }
                                    setRemoving(null);
                                }}
                            >
                                {t('admin.content.remove_item')}
                            </AlertDialogAction>
                        </AlertDialogFooter>
                    </AlertDialogContent>
                </AlertDialog>
            )}
        </>
    );
}

function SortableTableRow({
    row,
    onToggle,
    onRemove,
}: {
    row: SortableRow;
    onToggle: (visible: boolean) => void;
    onRemove?: () => void;
}) {
    const { t } = useTranslation();
    const {
        attributes,
        listeners,
        setNodeRef,
        setActivatorNodeRef,
        transform,
        transition,
        isDragging,
    } = useSortable({ id: row.key });

    return (
        <TableRow
            ref={setNodeRef}
            data-dragging={isDragging}
            style={{ transform: CSS.Transform.toString(transform), transition }}
            className="relative cursor-pointer data-[dragging=true]:z-10 data-[dragging=true]:opacity-80"
            onClick={() => router.visit(row.href)}
        >
            <TableCell onClick={(event) => event.stopPropagation()}>
                <Button
                    ref={setActivatorNodeRef}
                    variant="ghost"
                    size="icon-sm"
                    className="cursor-grab text-muted-foreground active:cursor-grabbing"
                    aria-label={`${t('admin.content.reorder')}: ${row.label}`}
                    {...attributes}
                    {...listeners}
                >
                    <IconGripVertical />
                </Button>
            </TableCell>
            <TableCell className="max-w-0 font-medium">
                <div className="flex items-center gap-2">
                    <Link
                        href={row.href}
                        className="truncate hover:underline"
                        onClick={(event) => event.stopPropagation()}
                    >
                        {row.label}
                    </Link>
                    {row.hidden && (
                        <Badge variant="secondary">
                            {t('admin.content.hidden')}
                        </Badge>
                    )}
                </div>
            </TableCell>
            <TableCell onClick={(event) => event.stopPropagation()}>
                <Switch
                    checked={!row.hidden}
                    onCheckedChange={onToggle}
                    aria-label={`${t('admin.content.visible')}: ${row.label}`}
                />
            </TableCell>
            {onRemove && (
                <TableCell onClick={(event) => event.stopPropagation()}>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        onClick={onRemove}
                        aria-label={`${t('admin.content.remove_item')}: ${row.label}`}
                    >
                        <IconTrash />
                    </Button>
                </TableCell>
            )}
        </TableRow>
    );
}
