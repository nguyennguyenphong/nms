import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleNotificationLogStatsProps {
    totalLogs: number;
    totalSent: number;
    totalDelivered: number;
    totalFailed: number;
}

export default function TempleNotificationLogStats({
    totalLogs,
    totalSent,
    totalDelivered,
    totalFailed,
}: TempleNotificationLogStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeNotificationLog.totalLogs')}
                value={totalLogs}
                color="blue"
                icon={<Icon name="category" size={20} />}
            />
            <StatCard
                label={t('templeNotificationLog.sentCount')}
                value={totalSent}
                color="cyan"
                icon={<Icon name="send" size={20} />}
            />
            <StatCard
                label={t('templeNotificationLog.deliveredCount')}
                value={totalDelivered}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeNotificationLog.failedCount')}
                value={totalFailed}
                color="red"
                icon={<Icon name="alertTriangle" size={20} />}
            />
        </SimpleGrid>
    );
}
