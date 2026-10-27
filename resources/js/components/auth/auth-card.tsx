import type { ReactNode } from 'react';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

/**
 * The card every Auth screen sits in: title, optional description, content
 * and an optional footer (links such as "Back to sign in").
 */
export function AuthCard({
    title,
    description,
    footer,
    children,
}: {
    title: string;
    description?: ReactNode;
    footer?: ReactNode;
    children?: ReactNode;
}) {
    return (
        <Card>
            <CardHeader>
                <CardTitle className="text-xl">{title}</CardTitle>
                {description && (
                    <CardDescription>{description}</CardDescription>
                )}
            </CardHeader>
            {children && (
                <CardContent className="flex flex-col gap-4">
                    {children}
                </CardContent>
            )}
            {footer && (
                <CardFooter className="justify-center text-sm text-muted-foreground">
                    {footer}
                </CardFooter>
            )}
        </Card>
    );
}
