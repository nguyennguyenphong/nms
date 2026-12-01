import { Group, Stack, Text, Title } from '@mantine/core';
import type { ReactNode } from 'react';

import PageBreadcrumbs, { type BreadcrumbItem } from '@/shared/ui/navigation/PageBreadcrumbs';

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
        <Stack gap="sm">
            {breadcrumbs.length > 0 && <PageBreadcrumbs items={breadcrumbs} />}
            <Group justify="space-between" align="flex-end" wrap="wrap" gap="md">
                <div>
                    <Title order={2}>{title}</Title>
                    {description && (
                        <Text size="sm" c="dimmed" mt={5}>
                            {description}
                        </Text>
                    )}
                </div>
                {actions && <Group gap="sm">{actions}</Group>}
            </Group>
        </Stack>
    );
}
