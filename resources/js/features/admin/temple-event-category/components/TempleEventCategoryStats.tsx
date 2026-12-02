import { Group, SimpleGrid, Stack, Text, ThemeIcon, type MantineColor } from '@mantine/core';
import { IconCategory, IconEye, IconEyeOff, IconTrash } from '@tabler/icons-react';
import type { ReactNode } from 'react';

import type { EventCategoryLabels } from '@/features/admin/temple-event-category/types';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TempleEventCategoryStatsProps {
    labels: EventCategoryLabels;
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

interface StatCardProps {
    label: string;
    value: number;
    color: MantineColor;
    icon: ReactNode;
    locale: string;
}

function StatCard({ label, value, color, icon, locale }: StatCardProps) {
    return (
        <SectionCard>
            <Group justify="space-between" align="center" wrap="nowrap">
                <Stack gap={4} miw={0}>
                    <Text size="sm" c="dimmed" lineClamp={1}>{label}</Text>
                    <Text size="xl" fw={700} className="tabular-nums">
                        {new Intl.NumberFormat(locale).format(value)}
                    </Text>
                </Stack>
                <ThemeIcon size={42} radius="md" variant="light" color={color}>
                    {icon}
                </ThemeIcon>
            </Group>
        </SectionCard>
    );
}

export default function TempleEventCategoryStats({
    labels,
    locale,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleEventCategoryStatsProps) {
    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={labels.total}
                value={totalCategories}
                color="blue"
                icon={<IconCategory size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.active_count}
                value={totalActive}
                color="green"
                icon={<IconEye size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.hidden_count}
                value={totalHidden}
                color="gray"
                icon={<IconEyeOff size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.deleted_count}
                value={totalDeleted}
                color="red"
                icon={<IconTrash size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
