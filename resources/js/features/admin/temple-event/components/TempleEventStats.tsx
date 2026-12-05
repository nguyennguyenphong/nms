import { SimpleGrid } from '@mantine/core';

import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';
import { useTranslation } from '@/shared/i18n';

interface TempleEventStatsProps {
    totalEvents: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleEventStats({
    totalEvents,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleEventStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t("templeEvent.totalEvents")}
                value={totalEvents}
                color="blue"
                icon={<Icon name="category" size={20} />}
            />
            <StatCard
                label={t("templeEvent.activeCount")}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t("templeEvent.hiddenCount")}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t("templeEvent.deletedCount")}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </SimpleGrid>
    );
}
