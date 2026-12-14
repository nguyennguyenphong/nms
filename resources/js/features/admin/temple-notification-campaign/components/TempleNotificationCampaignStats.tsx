import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleNotificationCampaignStatsProps {
    totalCampaigns: number;
    totalDraft: number;
    totalScheduled: number;
    totalCompleted: number;
    totalDeleted: number;
}

export default function TempleNotificationCampaignStats({
    totalCampaigns,
    totalDraft,
    totalScheduled,
    totalCompleted,
    totalDeleted,
}: TempleNotificationCampaignStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, lg: 5 }} spacing="md">
            <StatCard
                label={t('templeNotificationCampaign.totalCampaigns')}
                value={totalCampaigns}
                color="blue"
                icon={<Icon name="category" size={20} />}
            />
            <StatCard
                label={t('templeNotificationCampaign.draftCount')}
                value={totalDraft}
                color="yellow"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('templeNotificationCampaign.scheduledCount')}
                value={totalScheduled}
                color="cyan"
                icon={<Icon name="send" size={20} />}
            />
            <StatCard
                label={t('templeNotificationCampaign.completedCount')}
                value={totalCompleted}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeNotificationCampaign.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </SimpleGrid>
    );
}
