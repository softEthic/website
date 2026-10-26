import type { ReactNode } from 'react';
import { Badge } from '@/components/ui/badge';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useTranslation } from '@/lib/i18n';
import type { CmsTranslatedValue } from '@/types';

type LanguageTabsProps = {
    value: CmsTranslatedValue;
    /** The control for one language. */
    children: (locale: string) => ReactNode;
};

/**
 * One tab per supported language. A tab is flagged when its text is missing
 * while another language has some (the site then falls back to English).
 */
export function LanguageTabs({ value, children }: LanguageTabsProps) {
    const { t, supportedLocales } = useTranslation();
    const hasAny = Object.values(value).some(Boolean);

    return (
        <Tabs defaultValue={supportedLocales[0]}>
            <TabsList>
                {supportedLocales.map((locale) => (
                    <TabsTrigger key={locale} value={locale}>
                        {t(`admin.content.locales.${locale}`)}
                        {hasAny && !value[locale] && (
                            <Badge variant="outline">
                                {t(`admin.content.${locale}_missing`)}
                            </Badge>
                        )}
                    </TabsTrigger>
                ))}
            </TabsList>
            {supportedLocales.map((locale) => (
                <TabsContent key={locale} value={locale}>
                    {children(locale)}
                </TabsContent>
            ))}
        </Tabs>
    );
}
