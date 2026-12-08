import { SimpleGrid } from '@mantine/core';

import type { DonationFundStats as DonationFundStatsData } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface DonationFundStatsProps {
    stats: DonationFundStatsData;
}

export default function DonationFundStats({ stats }: DonationFundStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, sm: 2, lg: 4 }} spacing="md">
            <StatCard
                label={t('donationFund.totalFunds')}
                value={stats.total}
                icon={<Icon name="category" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('donationFund.activeCount')}
                value={stats.active}
                icon={<Icon name="eye" size={20} />}
                color="teal"
            />
            <StatCard
                label={t('donationFund.hiddenCount')}
                value={stats.hidden}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
            <StatCard
                label={t('donationFund.deletedCount')}
                value={stats.deleted}
                icon={<Icon name="trash" size={20} />}
                color="red"
            />
        </SimpleGrid>
    );
}
