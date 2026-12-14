import { SimpleGrid } from '@mantine/core';

import type { TempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface CampaignMetricsSectionProps {
    item: TempleNotificationCampaign;
}

export default function CampaignMetricsSection({ item }: CampaignMetricsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.campaignMetrics')}
            description={t('cards.campaignMetricsDescription')}
        >
            <SimpleGrid cols={{ base: 2, sm: 3, lg: 6 }} spacing="sm">
                <StatCard
                    label={t('templeNotificationCampaign.recipientCount')}
                    value={item.recipient_count}
                    color="blue"
                    icon={<Icon name="category" size={18} />}
                />
                <StatCard
                    label={t('templeNotificationCampaign.sentCount')}
                    value={item.sent_count}
                    color="cyan"
                    icon={<Icon name="send" size={18} />}
                />
                <StatCard
                    label={t('templeNotificationCampaign.deliveredCount')}
                    value={item.delivered_count}
                    color="green"
                    icon={<Icon name="eye" size={18} />}
                />
                <StatCard
                    label={t('templeNotificationCampaign.failedCount')}
                    value={item.failed_count}
                    color="red"
                    icon={<Icon name="alertTriangle" size={18} />}
                />
                <StatCard
                    label={t('templeNotificationCampaign.openedCount')}
                    value={item.opened_count}
                    color="indigo"
                    icon={<Icon name="eye" size={18} />}
                />
                <StatCard
                    label={t('templeNotificationCampaign.clickedCount')}
                    value={item.clicked_count}
                    color="teal"
                    icon={<Icon name="plus" size={18} />}
                />
            </SimpleGrid>
        </SectionCard>
    );
}
