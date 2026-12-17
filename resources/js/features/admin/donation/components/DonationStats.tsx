import { SimpleGrid } from '@mantine/core';

import type { DonationStats as DonationStatsData } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';
import { useSystemFormat } from '@/shared/utils/systemFormat';

interface DonationStatsProps {
    stats: DonationStatsData;
    locale: string;
}

export default function DonationStats({ stats }: DonationStatsProps) {
    const { t } = useTranslation();
    const { formatCurrency } = useSystemFormat();
    const formattedAmount = formatCurrency(stats.totalConfirmedAmount);

    return (
        <SimpleGrid cols={{ base: 1, sm: 2, lg: 4 }} spacing="md">
            <StatCard
                label={t('donation.totalDonations')}
                value={stats.total}
                icon={<Icon name="heart" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('donation.confirmedCount')}
                value={stats.confirmed}
                description={`${t('donation.totalConfirmedAmount')}: ${formattedAmount}`}
                icon={<Icon name="check" size={20} />}
                color="teal"
            />
            <StatCard
                label={t('donation.pendingCount')}
                value={stats.pending}
                icon={<Icon name="clock" size={20} />}
                color="yellow"
            />
            <StatCard
                label={t('donation.deletedCount')}
                value={stats.deleted}
                icon={<Icon name="trash" size={20} />}
                color="red"
            />
        </SimpleGrid>
    );
}
