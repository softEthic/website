import { IconExternalLink, IconId } from '@tabler/icons-react';
import type { RegisterStepProps } from '@/components/auth/register/types';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Field,
    FieldContent,
    FieldError,
    FieldGroup,
    FieldLabel,
    FieldLegend,
    FieldSet,
} from '@/components/ui/field';
import { useTranslation } from '@/lib/i18n';

/**
 * Step 5: agreements (AUTH-REG-08). The wizard's "Submit request" sends the form.
 */
export function AgreementsStep({ form, agreements }: RegisterStepProps) {
    const { t } = useTranslation();

    return (
        <FieldGroup>
            <Alert>
                <IconId />
                <AlertDescription>
                    {t('pages.account.bring_id')}
                </AlertDescription>
            </Alert>
            <FieldSet>
                <FieldLegend variant="label">
                    {t('pages.register.agreements_legend')}
                </FieldLegend>
                <FieldGroup className="gap-3">
                    {agreements.map((agreement) => {
                        const error =
                            form.errors[
                                `agreements.${agreement.key}` as keyof typeof form.errors
                            ];

                        return (
                            <Field
                                key={agreement.key}
                                orientation="horizontal"
                                data-invalid={!!error}
                            >
                                <Checkbox
                                    id={`agreement-${agreement.key}`}
                                    checked={
                                        form.data.agreements[agreement.key] ??
                                        false
                                    }
                                    aria-invalid={!!error}
                                    onCheckedChange={(checked) =>
                                        form.setData('agreements', {
                                            ...form.data.agreements,
                                            [agreement.key]: checked === true,
                                        })
                                    }
                                />
                                <FieldContent>
                                    <FieldLabel
                                        htmlFor={`agreement-${agreement.key}`}
                                        className="font-normal"
                                    >
                                        {t('pages.register.agreement', {
                                            document: t(
                                                `pages.register.agreements.${agreement.key}`,
                                            ),
                                        })}
                                    </FieldLabel>
                                    <a
                                        href={agreement.url}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="inline-flex items-center gap-1 text-sm text-muted-foreground underline underline-offset-4"
                                    >
                                        {t('pages.register.read_document')}
                                        <IconExternalLink
                                            className="size-3.5"
                                            aria-hidden="true"
                                        />
                                        <span className="sr-only">
                                            {t('pages.register.new_tab')}
                                        </span>
                                    </a>
                                    <FieldError>{error}</FieldError>
                                </FieldContent>
                            </Field>
                        );
                    })}
                </FieldGroup>
            </FieldSet>
        </FieldGroup>
    );
}
