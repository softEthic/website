import { AppPlaceholder } from '@/components/app/app-placeholder';

export default function AccountUnavailable() {
    return (
        <AppPlaceholder
            titleKey="pages.auth.unavailable"
            task="AUTH-LOGIN-03"
        />
    );
}
