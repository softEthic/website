import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from '@/lib/i18n';
import { contact } from '@/routes';

/**
 * "Contact an organizer": the site contact email when set, otherwise the
 * contact page.
 */
export function ContactOrganizers() {
    const { t } = useTranslation();
    const { contactEmail } = usePage().props.cms.site;
    const className =
        'font-medium text-foreground underline-offset-4 hover:underline';

    return contactEmail ? (
        <a href={`mailto:${contactEmail}`} className={className}>
            {t('pages.account.contact')}
        </a>
    ) : (
        <Link href={contact()} className={className}>
            {t('pages.account.contact')}
        </Link>
    );
}
