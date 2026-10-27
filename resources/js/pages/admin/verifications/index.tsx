import { Head, router, useForm, usePage } from '@inertiajs/react';
import { IconId, IconMail, IconPhone } from '@tabler/icons-react';
import type { FormEvent, ReactNode } from 'react';
import { useState } from 'react';
import {
    DataTable,
    useTable,
    type DataTableColumn,
} from '@/components/app/data-table';
import { Alert, AlertDescription } from '@/components/ui/alert';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Field, FieldError, FieldLabel } from '@/components/ui/field';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { Spinner } from '@/components/ui/spinner';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/lib/i18n';
import verifications from '@/routes/admin/verifications';
import type { Paginated, TableState } from '@/types';

type PendingMember = {
    id: number;
    name: string;
    firstName: string | null;
    lastName: string | null;
    email: string;
    emailVerified: boolean;
    phone: string | null;
    address: string | null;
    registeredAt: string | null;
    skills: string[];
    application: {
        availabilityHoursPerWeek: number | null;
        commitmentDuration: 'short_term' | 'long_term' | 'not_sure' | null;
        impactTeams: string[];
        impactTeamOther: string | null;
        contributionIdea: string | null;
        commitsExtraTime: boolean;
        attendsMeetups: boolean;
        preferredTimes: string | null;
        educationBackground: string | null;
        professionalExperience: string | null;
        previousVolunteerExperience: string | null;
        missionInterest: string | null;
    } | null;
};

/**
 * The verification queue (ADM-VER-01, ADM-VER-02): members waiting to be
 * verified in person, oldest first. Open one to see their Join Us answers,
 * then verify or reject.
 */
export default function Verifications({
    members,
    table: state,
}: {
    members: Paginated<PendingMember>;
    table: TableState;
}) {
    const { t, locale } = useTranslation();
    const { status } = usePage().props;
    const table = useTable(verifications.index.url(), state, ['members']);
    const [openId, setOpenId] = useState<number | null>(null);
    const date = new Intl.DateTimeFormat(locale, { dateStyle: 'medium' });
    const open = members.data.find((member) => member.id === openId) ?? null;

    const columns: DataTableColumn<PendingMember>[] = [
        {
            key: 'name',
            header: t('admin.members.columns.member'),
            sortable: true,
            cell: (member) => (
                <div className="flex min-w-0 flex-col">
                    <span className="truncate font-medium">{member.name}</span>
                    <span className="truncate text-xs text-muted-foreground">
                        {member.email}
                    </span>
                </div>
            ),
        },
        {
            key: 'phone',
            header: t('admin.verifications.phone'),
            className: 'hidden md:table-cell',
            cell: (member) => member.phone ?? '—',
        },
        {
            key: 'teams',
            header: t('admin.verifications.teams'),
            className: 'hidden lg:table-cell',
            cell: (member) => (
                <div className="flex flex-wrap gap-1">
                    {(member.application?.impactTeams ?? []).map((team) => (
                        <Badge key={team} variant="secondary">
                            {t(`pages.register.teams.${team}`)}
                        </Badge>
                    ))}
                </div>
            ),
        },
        {
            key: 'availability',
            header: t('admin.verifications.availability'),
            className: 'hidden lg:table-cell',
            cell: (member) =>
                member.application?.availabilityHoursPerWeek
                    ? t('admin.verifications.hours', {
                          hours: member.application.availabilityHoursPerWeek,
                      })
                    : '—',
        },
        {
            key: 'created_at',
            header: t('admin.verifications.registered'),
            sortable: true,
            cell: (member) =>
                member.registeredAt
                    ? date.format(new Date(member.registeredAt))
                    : '—',
        },
    ];

    return (
        <>
            <Head title={t('nav.admin.verifications')} />
            <div className="flex flex-col gap-6">
                <div className="flex flex-col gap-1">
                    <h2 className="text-xl font-semibold">
                        {t('nav.admin.verifications')}
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        {t('admin.verifications.description')}
                    </p>
                </div>
                <Alert>
                    <IconId />
                    <AlertDescription>
                        {t('admin.verifications.id_reminder')}
                    </AlertDescription>
                </Alert>
                {status && (
                    <Alert>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}
                <DataTable
                    data={members}
                    columns={columns}
                    state={state}
                    table={table}
                    rowKey={(member) => member.id}
                    onRowClick={(member) => setOpenId(member.id)}
                    searchPlaceholder={t('admin.verifications.search')}
                    emptyMessage={t('admin.verifications.empty')}
                />
            </div>
            <MemberSheet member={open} onClose={() => setOpenId(null)} />
        </>
    );
}

function Answer({ label, children }: { label: string; children: ReactNode }) {
    return (
        <div className="flex flex-col gap-1">
            <dt className="text-xs font-medium text-muted-foreground">
                {label}
            </dt>
            <dd className="text-sm whitespace-pre-line">{children || '—'}</dd>
        </div>
    );
}

/**
 * One member's Join Us answers, with Verify and Reject.
 */
function MemberSheet({
    member,
    onClose,
}: {
    member: PendingMember | null;
    onClose: () => void;
}) {
    const { t, locale } = useTranslation();
    const [verifying, setVerifying] = useState(false);
    const application = member?.application;

    return (
        <Sheet
            open={member !== null}
            onOpenChange={(isOpen) => !isOpen && onClose()}
        >
            <SheetContent className="w-full sm:max-w-lg">
                {member && (
                    <>
                        <SheetHeader>
                            <SheetTitle>{member.name}</SheetTitle>
                            <SheetDescription>
                                {member.registeredAt &&
                                    t('admin.verifications.registered_on', {
                                        date: new Intl.DateTimeFormat(locale, {
                                            dateStyle: 'long',
                                        }).format(
                                            new Date(member.registeredAt),
                                        ),
                                    })}
                            </SheetDescription>
                        </SheetHeader>
                        <div className="flex flex-1 flex-col gap-5 overflow-y-auto px-4">
                            <div className="flex flex-col gap-2 text-sm">
                                <span className="flex items-center gap-2">
                                    <IconMail className="size-4 text-muted-foreground" />
                                    <a
                                        href={`mailto:${member.email}`}
                                        className="underline underline-offset-4"
                                    >
                                        {member.email}
                                    </a>
                                    <Badge
                                        variant={
                                            member.emailVerified
                                                ? 'secondary'
                                                : 'outline'
                                        }
                                    >
                                        {member.emailVerified
                                            ? t(
                                                  'admin.verifications.email_confirmed',
                                              )
                                            : t(
                                                  'admin.verifications.email_unconfirmed',
                                              )}
                                    </Badge>
                                </span>
                                {member.phone && (
                                    <span className="flex items-center gap-2">
                                        <IconPhone className="size-4 text-muted-foreground" />
                                        <a
                                            href={`tel:${member.phone}`}
                                            className="underline underline-offset-4"
                                        >
                                            {member.phone}
                                        </a>
                                    </span>
                                )}
                            </div>
                            <Alert>
                                <IconId />
                                <AlertDescription>
                                    {t('admin.verifications.id_check', {
                                        first: member.firstName ?? '',
                                        last: member.lastName ?? '',
                                    })}
                                </AlertDescription>
                            </Alert>
                            <dl className="flex flex-col gap-4">
                                <Answer
                                    label={t('pages.register.fields.address')}
                                >
                                    {member.address}
                                </Answer>
                                <Answer
                                    label={t('pages.register.fields.skills')}
                                >
                                    {member.skills.join(', ')}
                                </Answer>
                                {application && (
                                    <>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.impact_teams',
                                            )}
                                        >
                                            {[
                                                ...application.impactTeams.map(
                                                    (team) =>
                                                        t(
                                                            `pages.register.teams.${team}`,
                                                        ),
                                                ),
                                                application.impactTeamOther,
                                            ]
                                                .filter(Boolean)
                                                .join(', ')}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.availability_hours_per_week',
                                            )}
                                        >
                                            {application.availabilityHoursPerWeek &&
                                                t('admin.verifications.hours', {
                                                    hours: application.availabilityHoursPerWeek,
                                                })}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.commitment_duration',
                                            )}
                                        >
                                            {application.commitmentDuration &&
                                                t(
                                                    `pages.register.durations.${application.commitmentDuration}`,
                                                )}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.preferred_times',
                                            )}
                                        >
                                            {application.preferredTimes}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'admin.verifications.commitments',
                                            )}
                                        >
                                            {[
                                                application.attendsMeetups &&
                                                    t(
                                                        'pages.register.fields.attends_meetups',
                                                    ),
                                                application.commitsExtraTime &&
                                                    t(
                                                        'pages.register.fields.commits_extra_time',
                                                    ),
                                            ]
                                                .filter(Boolean)
                                                .join('\n')}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.mission_interest',
                                            )}
                                        >
                                            {application.missionInterest}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.contribution_idea',
                                            )}
                                        >
                                            {application.contributionIdea}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.education_background',
                                            )}
                                        >
                                            {application.educationBackground}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.professional_experience',
                                            )}
                                        >
                                            {application.professionalExperience}
                                        </Answer>
                                        <Answer
                                            label={t(
                                                'pages.register.fields.previous_volunteer_experience',
                                            )}
                                        >
                                            {
                                                application.previousVolunteerExperience
                                            }
                                        </Answer>
                                    </>
                                )}
                            </dl>
                        </div>
                        <SheetFooter className="flex-row justify-end gap-2">
                            <RejectButton member={member} onDone={onClose} />
                            <AlertDialog>
                                <AlertDialogTrigger
                                    render={<Button disabled={verifying} />}
                                >
                                    {verifying && (
                                        <Spinner data-icon="inline-start" />
                                    )}
                                    {t('admin.verifications.verify')}
                                </AlertDialogTrigger>
                                <AlertDialogContent>
                                    <AlertDialogHeader>
                                        <AlertDialogTitle>
                                            {t(
                                                'admin.verifications.verify_confirm',
                                                { name: member.name },
                                            )}
                                        </AlertDialogTitle>
                                        <AlertDialogDescription>
                                            {t(
                                                'admin.verifications.verify_help',
                                            )}
                                        </AlertDialogDescription>
                                    </AlertDialogHeader>
                                    <AlertDialogFooter>
                                        <AlertDialogCancel>
                                            {t('admin.content.cancel')}
                                        </AlertDialogCancel>
                                        <AlertDialogAction
                                            onClick={() =>
                                                router.post(
                                                    verifications.verify.url(
                                                        member.id,
                                                    ),
                                                    {},
                                                    {
                                                        preserveScroll: true,
                                                        onStart: () =>
                                                            setVerifying(true),
                                                        onFinish: () =>
                                                            setVerifying(false),
                                                        onSuccess: onClose,
                                                    },
                                                )
                                            }
                                        >
                                            {t('admin.verifications.verify')}
                                        </AlertDialogAction>
                                    </AlertDialogFooter>
                                </AlertDialogContent>
                            </AlertDialog>
                        </SheetFooter>
                    </>
                )}
            </SheetContent>
        </Sheet>
    );
}

/**
 * Reject with a required reason (kept for organizers only).
 */
function RejectButton({
    member,
    onDone,
}: {
    member: PendingMember;
    onDone: () => void;
}) {
    const { t } = useTranslation();
    const [open, setOpen] = useState(false);
    const form = useForm({ reason: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(verifications.reject.url(member.id), {
            preserveScroll: true,
            onSuccess: () => {
                setOpen(false);
                form.reset();
                onDone();
            },
        });
    }

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger render={<Button variant="outline" />}>
                {t('admin.verifications.reject')}
            </DialogTrigger>
            <DialogContent>
                <form onSubmit={submit} className="flex flex-col gap-4">
                    <DialogHeader>
                        <DialogTitle>
                            {t('admin.verifications.reject_title', {
                                name: member.name,
                            })}
                        </DialogTitle>
                        <DialogDescription>
                            {t('admin.verifications.reject_help')}
                        </DialogDescription>
                    </DialogHeader>
                    <Field data-invalid={!!form.errors.reason}>
                        <FieldLabel htmlFor="reason">
                            {t('admin.verifications.reason')}
                        </FieldLabel>
                        <Textarea
                            id="reason"
                            value={form.data.reason}
                            maxLength={1000}
                            aria-invalid={!!form.errors.reason}
                            onChange={(event) =>
                                form.setData('reason', event.target.value)
                            }
                        />
                        <FieldError>{form.errors.reason}</FieldError>
                    </Field>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="ghost"
                            onClick={() => setOpen(false)}
                        >
                            {t('admin.content.cancel')}
                        </Button>
                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={
                                form.processing ||
                                form.data.reason.trim() === ''
                            }
                        >
                            {form.processing && (
                                <Spinner data-icon="inline-start" />
                            )}
                            {t('admin.verifications.reject')}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
