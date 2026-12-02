import { Group, Paper, Stack, Text, ThemeIcon } from '@mantine/core';
import type { ComponentType } from 'react';

interface MetricCardProps {
    label: string;
    value: string;
    detail: string;
    color: string;
    icon: ComponentType<{ size?: number; stroke?: number }>;
}

export default function MetricCard({
    label,
    value,
    detail,
    color,
    icon: Icon,
}: MetricCardProps) {
    return (
        <Paper withBorder radius="md" p="lg" className="h-full bg-white">
            <Group justify="space-between" align="flex-start" wrap="nowrap">
                <Stack gap={6}>
                    <Text size="sm" c="dimmed" fw={500}>{label}</Text>
                    <Text size="xl" fw={700} className="tabular-nums">{value}</Text>
                    <Text size="xs" c="dimmed">{detail}</Text>
                </Stack>

                <ThemeIcon size={46} radius="md" variant="light" color={color}>
                    <Icon size={22} stroke={1.8} />
                </ThemeIcon>
            </Group>
        </Paper>
    );
}
