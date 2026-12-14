import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleNotificationTemplateStatsProps {
    totalTemplates: number;
    totalActive: number;
    totalInactive: number;
    totalDeleted: number;
}

export default function TempleNotificationTemplateStats({
    totalTemplates,
    totalActive,
    totalInactive,
    totalDeleted,
}: TempleNotificationTemplateStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeNotificationTemplate.totalTemplates')}
                value={totalTemplates}
                color="blue"
                icon={<Icon name="category" size={20} />}
            />
            <StatCard
                label={t('templeNotificationTemplate.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeNotificationTemplate.inactiveCount')}
                value={totalInactive}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('templeNotificationTemplate.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </SimpleGrid>
    );
}
