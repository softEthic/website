import type { FormDataKeys } from '@inertiajs/core';
import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import { IconArrowLeft } from '@tabler/icons-react';
import type { ComponentType, FormEvent } from 'react';
import { useEffect, useRef, useState } from 'react';
import { focusFirstInvalid } from '@/components/auth/focus-first-invalid';
import { AccountStep } from '@/components/auth/register/step-account';
import { AgreementsStep } from '@/components/auth/register/step-agreements';
import { InterestsStep } from '@/components/auth/register/step-interests';
import { MotivationStep } from '@/components/auth/register/step-motivation';
import { SkillsStep } from '@/components/auth/register/step-skills';
import {
    emptyRegisterData,
    type AgreementLink,
    type RegisterData,
    type RegisterStepProps,
    type SkillCategory,
} from '@/components/auth/register/types';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Progress } from '@/components/ui/progress';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { login, register } from '@/routes';
import registration from '@/routes/register';

type RegisterProps = {
    /** Fields of each step (RegisterRequest::STEPS). */
    steps: Record<string, string[]>;
    maxSkills: number;
    skillCategories: SkillCategory[];
    agreements: AgreementLink[];
    passwordRules: string;
};

const STEP_COMPONENTS: ComponentType<RegisterStepProps>[] = [
    AccountStep,
    MotivationStep,
    SkillsStep,
    InterestsStep,
    AgreementsStep,
];

const STEP_KEYS = [
    'account',
    'motivation',
    'skills',
    'interests',
    'agreements',
];

function stepFromUrl(url: string): number {
    const step = Number(
        new URLSearchParams(url.split('?')[1] ?? '').get('step'),
    );

    return Number.isInteger(step) && step >= 1 && step <= STEP_COMPONENTS.length
        ? step
        : 1;
}

/**
 * The Join Us wizard (AUTH-REG-01): five steps, one form. Answers are
 * remembered in history state (not passwords), the step is in `?step=` so
 * Back/Forward work, Continue validates the step on the server with
 * Precognition, and the last step submits everything (AUTH-REG-06).
 */
export default function Register({
    steps,
    maxSkills,
    skillCategories,
    agreements,
    passwordRules,
}: RegisterProps) {
    const { t } = useTranslation();
    const { url } = usePage();
    const formRef = useRef<HTMLFormElement>(null);
    const step = stepFromUrl(url);
    const isLast = step === STEP_COMPONENTS.length;
    const form = useForm<RegisterData>(
        'Register',
        emptyRegisterData(agreements),
    )
        .dontRemember('password', 'password_confirmation')
        .withPrecognition(registration.store());
    /**
     * Continue's own busy state. Not `form.validating`: blurring the last
     * field on click starts a field check, and disabling the button then
     * would swallow the click.
     */
    const [checkingStep, setCheckingStep] = useState(false);
    /** Set when a step check fails for another reason than invalid fields (rate limit, server, network). */
    const [stepFailed, setStepFailed] = useState(false);
    const busy = checkingStep || form.processing;
    /**
     * Set the moment a request starts. State only updates on the next render,
     * so without this a double click sends the form twice: the first creates
     * the member and the second fails with "email already registered".
     */
    const inFlight = useRef(false);

    useEffect(() => {
        // Precognition debounces checks (1.5 s by default); keep Continue snappy.
        form.setValidationTimeout(300);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    function goTo(next: number) {
        router.push({
            url: `${register.url()}?step=${next}`,
            preserveState: true,
            preserveScroll: false,
        });
    }

    /**
     * After a failed submit, open the first step that has an error.
     */
    function showFirstError(errors: Record<string, string>) {
        const errorFields = Object.keys(errors);
        const firstStep = Object.entries(steps).find(([, fields]) =>
            errorFields.some((error) =>
                fields.some(
                    (field) =>
                        error === field ||
                        error.startsWith(`${field.replace('.*', '')}.`),
                ),
            ),
        );

        if (firstStep && Number(firstStep[0]) !== step) {
            goTo(Number(firstStep[0]));
        }

        focusFirstInvalid(formRef.current);
    }

    function submit(event: FormEvent) {
        event.preventDefault();

        if (busy || inFlight.current) {
            return;
        }

        inFlight.current = true;

        if (!isLast) {
            let answered = false;

            setCheckingStep(true);
            setStepFailed(false);
            form.validate({
                only: steps[String(step)] as FormDataKeys<RegisterData>[],
                onSuccess: () => {
                    answered = true;
                    goTo(step + 1);
                },
                onValidationError: () => {
                    answered = true;
                    focusFirstInvalid(formRef.current);
                },
                onFinish: () => {
                    inFlight.current = false;
                    setCheckingStep(false);
                    setStepFailed(!answered);
                },
            });

            return;
        }

        form.submit({
            onError: showFirstError,
            onFinish: () => {
                inFlight.current = false;
            },
        });
    }

    const StepComponent = STEP_COMPONENTS[step - 1];

    return (
        <>
            <Head title={t('pages.auth.register')} />
            <Card>
                <CardHeader>
                    <CardDescription>
                        {t('pages.register.progress', {
                            step,
                            total: STEP_COMPONENTS.length,
                        })}
                    </CardDescription>
                    <CardTitle className="text-xl">
                        {t(`pages.register.steps.${STEP_KEYS[step - 1]}`)}
                    </CardTitle>
                    <Progress
                        value={(step / STEP_COMPONENTS.length) * 100}
                        aria-label={t('pages.register.progress', {
                            step,
                            total: STEP_COMPONENTS.length,
                        })}
                    />
                </CardHeader>
                <form ref={formRef} onSubmit={submit} noValidate>
                    <CardContent className="flex flex-col gap-4">
                        {stepFailed && (
                            <Alert variant="destructive">
                                <AlertDescription>
                                    {t('pages.register.step_failed')}
                                </AlertDescription>
                            </Alert>
                        )}
                        <StepComponent
                            form={form}
                            skillCategories={skillCategories}
                            maxSkills={maxSkills}
                            agreements={agreements}
                            passwordRules={passwordRules}
                        />
                    </CardContent>
                    <CardFooter className="mt-6 justify-between gap-2">
                        {step > 1 ? (
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => goTo(step - 1)}
                            >
                                <IconArrowLeft data-icon="inline-start" />
                                {t('pages.register.back')}
                            </Button>
                        ) : (
                            <Button
                                variant="link"
                                className="px-0"
                                render={<Link href={login()} />}
                            >
                                {t('pages.register.have_account')}
                            </Button>
                        )}
                        <Button type="submit" aria-disabled={busy}>
                            {busy && <Spinner data-icon="inline-start" />}
                            {isLast
                                ? t('pages.register.submit')
                                : t('pages.register.continue')}
                        </Button>
                    </CardFooter>
                </form>
            </Card>
        </>
    );
}
