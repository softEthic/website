import { IconLink } from '@tabler/icons-react';
import type { ComponentType } from 'react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldDescription,
    FieldError,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { Spinner } from '@/components/ui/spinner';
import { useId } from 'react';

type UrlPopoverButtonProps = {
    buttonLabel: string;
    fieldLabel: string;
    submitLabel: string;
    placeholder: string;
    hint?: string;
    icon?: ComponentType;
    /** Use the URL; resolve with an error message to keep the popover open. */
    onSubmit: (url: string) => Promise<string | null> | string | null;
};

/**
 * A button that opens a small form to paste a link (http or https).
 */
export function UrlPopoverButton({
    buttonLabel,
    fieldLabel,
    submitLabel,
    placeholder,
    hint,
    icon: Icon = IconLink,
    onSubmit,
}: UrlPopoverButtonProps) {
    const id = useId();
    const [open, setOpen] = useState(false);
    const [url, setUrl] = useState('');
    const [error, setError] = useState<string | null>(null);
    const [busy, setBusy] = useState(false);

    async function submit() {
        setBusy(true);
        const problem = await onSubmit(url.trim());
        setBusy(false);
        setError(problem);

        if (problem === null) {
            setUrl('');
            setOpen(false);
        }
    }

    return (
        <Popover
            open={open}
            onOpenChange={(next) => {
                setOpen(next);
                setError(null);
            }}
        >
            <PopoverTrigger render={<Button variant="outline" />}>
                <Icon data-icon="inline-start" />
                {buttonLabel}
            </PopoverTrigger>
            <PopoverContent className="flex w-96 max-w-[calc(100vw-2rem)] flex-col gap-2">
                <form
                    className="flex flex-col gap-2"
                    onSubmit={(event) => {
                        event.preventDefault();
                        void submit();
                    }}
                >
                    <Field data-invalid={!!error}>
                        <FieldLabel htmlFor={id}>{fieldLabel}</FieldLabel>
                        <Input
                            id={id}
                            type="url"
                            value={url}
                            placeholder={placeholder}
                            onChange={(event) => setUrl(event.target.value)}
                            aria-invalid={!!error}
                        />
                        {hint && <FieldDescription>{hint}</FieldDescription>}
                        <FieldError>{error}</FieldError>
                    </Field>
                    <Button
                        type="submit"
                        disabled={!/^https?:\/\/\S+$/.test(url.trim()) || busy}
                    >
                        {busy && <Spinner data-icon="inline-start" />}
                        {submitLabel}
                    </Button>
                </form>
            </PopoverContent>
        </Popover>
    );
}
