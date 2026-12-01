import { Group, Paper, Stack, Text, Title } from '@mantine/core';
import type { ReactNode } from 'react';

interface SectionCardProps {
    title?: string;
    description?: string;
    actions?: ReactNode;
    children: ReactNode;
    padding?: string | number;
}

export default function SectionCard({
    title,
    description,
    actions,
    children,
    padding = 'lg',
}: SectionCardProps) {
    return (
        <Paper withBorder radius="lg" p={padding} className="bg-white" shadow="sm">
            {(title || description || actions) && (
                <Group justify="space-between" align="flex-start" mb="md">
                    <Stack gap={4}>
                        {title && <Title order={4}>{title}</Title>}
                        {description && <Text size="sm" c="dimmed">{description}</Text>}
                    </Stack>
                    {actions}
                </Group>
            )}
            {children}
        </Paper>
    );
}
