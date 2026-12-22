import type { TempleRefugePeriodIndexProps } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleRefugePeriodStatsProps {
    stats: TempleRefugePeriodIndexProps['stats'];
}

export default function TempleRefugePeriodStats({
    stats,
}: TempleRefugePeriodStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
            <StatCard
                label={t('templeRefugePeriods.totalPeriods')}
                value={stats.total ?? 0}
                icon={<Icon name="calendar" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeRefugePeriods.openCount')}
                value={stats.open ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('templeRefugePeriods.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="certificate" size={20} />}
                color="teal"
            />
        </AppSimpleGrid>
    );
}
