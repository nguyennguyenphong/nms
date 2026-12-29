import { Group, Stack } from '@mantine/core';
import type { ReactNode } from 'react';

import PageBreadcrumbs, { type BreadcrumbItem } from '@/shared/ui/navigation/PageBreadcrumbs';
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppTitle from '@/shared/ui/typography/AppTitle';
import AppText from '@/shared/ui/typography/AppText';

interface PageHeaderProps {
    title: string;
    description?: string;
    breadcrumbs?: BreadcrumbItem[];
    actions?: ReactNode;
}

export default function PageHeader({
    title,
    description,
    breadcrumbs = [],
    actions,
}: PageHeaderProps) {
    return (
        <>
            {breadcrumbs.length > 0 && <PageBreadcrumbs items={breadcrumbs} />}
            <SectionCard>
                <Stack gap="sm">
                    <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div className="min-w-0 flex-1">
                            <AppTitle order={2} className="break-words text-xl sm:text-2xl">
                                {title}
                            </AppTitle>
                            {description && (
                                <AppText size="sm" c="dimmed" mt={5} className="break-words">
                                    {description}
                                </AppText>
                            )}
                        </div>
                        {actions && (
                            <Group gap="xs" wrap="wrap" className="shrink-0">
                                {actions}
                            </Group>
                        )}
                    </div>
                </Stack>
            </SectionCard>
        </>
    );
}
