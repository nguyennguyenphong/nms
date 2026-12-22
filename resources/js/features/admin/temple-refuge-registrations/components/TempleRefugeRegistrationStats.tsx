import type { TempleRefugeRegistrationIndexProps } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleRefugeRegistrationStatsProps {
    stats: TempleRefugeRegistrationIndexProps['stats'];
}

export default function TempleRefugeRegistrationStats({
    stats,
}: TempleRefugeRegistrationStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
            <StatCard
                label={t('templeRefugeRegistrations.totalRegistrations')}
                value={stats.total ?? 0}
                icon={<Icon name="users" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeRefugeRegistrations.completedCount')}
                value={stats.completed ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('templeRefugeRegistrations.pendingCount')}
                value={stats.pending ?? 0}
                icon={<Icon name="clock" size={20} />}
                color="orange"
            />
        </AppSimpleGrid>
    );
}
