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
                    <Group justify="space-between" align="flex-end" wrap="wrap" gap="md">
                        <div>
                            <AppTitle order={2}>{title}</AppTitle>
                            {description && (
                                <AppText size="sm" c="dimmed" mt={5}>
                                    {description}
                                </AppText>
                            )}
                        </div>
                        {actions && <Group gap="sm">{actions}</Group>}
                    </Group>
                </Stack>
            </SectionCard>
        </>
    );
}
