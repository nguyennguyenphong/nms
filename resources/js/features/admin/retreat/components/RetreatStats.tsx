import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface RetreatStatsProps {
    locale: string;
    totalRetreats: number;
    totalActive: number;
    totalOngoing: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function RetreatStats({
    locale,
    totalRetreats,
    totalActive,
    totalOngoing,
    totalHidden,
    totalDeleted,
}: RetreatStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, lg: 5 }} spacing="md">
            <StatCard
                label={t('retreat.totalRetreats')}
                value={totalRetreats}
                color="blue"
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('retreat.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('retreat.ongoingCount')}
                value={totalOngoing}
                color="cyan"
                icon={<Icon name="clock" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('retreat.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('retreat.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
