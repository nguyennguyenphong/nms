import { Group, Paper, Skeleton, Stack, Text, Title } from '@mantine/core';
import type { ReactNode } from 'react';

interface SectionCardProps {
    title?: string;
    description?: string;
    actions?: ReactNode;
    children: ReactNode;
    padding?: string | number;
    loading?: boolean;
    skeleton?: ReactNode;
}

export default function SectionCard({
    title,
    description,
    actions,
    children,
    padding = 'lg',
    loading = false,
    skeleton,
}: SectionCardProps) {
    return (
        <Paper
            withBorder
            radius="lg"
            p={padding}
            className="bg-white"
            shadow="sm"
            aria-busy={loading}
        >
            {loading && (title || description || actions) ? (
                <Group justify="space-between" align="flex-start" mb="md">
                    <Stack gap={6} w="65%">
                        <Skeleton height={18} width="45%" />
                        <Skeleton height={12} width="75%" />
                    </Stack>
                    {actions && <Skeleton height={32} width={88} radius="sm" />}
                </Group>
            ) : (
                (title || description || actions) && (
                    <Group justify="space-between" align="flex-start" mb="md">
                        <Stack gap={4}>
                            {title && <Title order={4}>{title}</Title>}
                            {description && <Text size="sm" c="dimmed">{description}</Text>}
                        </Stack>
                        {actions}
                    </Group>
                )
            )}
            {loading ? (
                skeleton ?? (
                    <Stack gap="sm" aria-hidden="true">
                        <Skeleton height={16} width="70%" />
                        <Skeleton height={12} />
                        <Skeleton height={12} width="88%" />
                    </Stack>
                )
            ) : (
                children
            )}
        </Paper>
    );
}
