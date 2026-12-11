import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface CharityActivityStatsProps {
    totalActivities: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function CharityActivityStats({
    totalActivities,
    totalActive,
    totalHidden,
    totalDeleted,
}: CharityActivityStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('charityActivity.totalActivities')}
                value={totalActivities}
                color="blue"
                icon={<Icon name="heart" size={20} />}
            />
            <StatCard
                label={t('charityActivity.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('charityActivity.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('charityActivity.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </SimpleGrid>
    );
}
