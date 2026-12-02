import { SimpleGrid } from '@mantine/core';

import type { EventCategoryLabels } from '@/features/admin/temple-event-category/types';
import { Icon } from '@/shared/ui/icons/Icon';
import StatCard from '@/shared/ui/data-display/StatCard';

interface TempleEventCategoryStatsProps {
    labels: EventCategoryLabels;
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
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
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.active_count}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.hidden_count}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={labels.deleted_count}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
