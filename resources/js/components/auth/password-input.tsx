import { IconEye, IconEyeOff } from '@tabler/icons-react';
import type { ComponentProps } from 'react';
import { useState } from 'react';
import {
    InputGroup,
    InputGroupAddon,
    InputGroupButton,
    InputGroupInput,
} from '@/components/ui/input-group';
import { useTranslation } from '@/lib/i18n';

/**
 * A password input with a show/hide button (AUTH-UI-01).
 */
export function PasswordInput(
    props: Omit<ComponentProps<typeof InputGroupInput>, 'type'>,
) {
    const { t } = useTranslation();
    const [visible, setVisible] = useState(false);

    return (
        <InputGroup>
            <InputGroupInput {...props} type={visible ? 'text' : 'password'} />
            <InputGroupAddon align="inline-end">
                <InputGroupButton
                    size="icon-xs"
                    onClick={() => setVisible(!visible)}
                    aria-label={
                        visible
                            ? t('pages.password.hide')
                            : t('pages.password.show')
                    }
                    aria-pressed={visible}
                >
                    {visible ? <IconEyeOff /> : <IconEye />}
                </InputGroupButton>
            </InputGroupAddon>
        </InputGroup>
    );
}
