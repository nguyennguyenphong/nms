import { Group, Stack, Text, ThemeIcon } from '@mantine/core';
import type { IconName } from '@/shared/ui/icons/types';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface MetricCardProps {
    label: string;
    value: string;
    detail: string;
    color: string;
    icon: IconName;
}

export default function MetricCard({
    label,
    value,
    detail,
    color,
    icon,
}: MetricCardProps) {
    return (
        <SectionCard>
            <Group justify="space-between" align="flex-start" wrap="nowrap">
                <Stack gap={6}>
                    <Text size="sm" c="dimmed" fw={500}>{label}</Text>
                    <Text size="xl" fw={700} className="tabular-nums">{value}</Text>
                    <Text size="xs" c="dimmed">{detail}</Text>
                </Stack>

                <ThemeIcon size={46} radius="md" variant="light" color={color}>
                    <Icon name={icon} size={22} stroke={1.8} />
                </ThemeIcon>
            </Group>
        </SectionCard>
    );
}
