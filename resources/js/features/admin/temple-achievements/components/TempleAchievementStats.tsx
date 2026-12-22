import type { TempleAchievementIndexProps } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleAchievementStatsProps {
    stats: TempleAchievementIndexProps['stats'];
}

export default function TempleAchievementStats({
    stats,
}: TempleAchievementStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }}>
            <StatCard
                label={t('templeAchievements.totalAchievements')}
                value={stats.total ?? 0}
                icon={<Icon name="award" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeAchievements.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="check" size={20} />}
                color="teal"
            />
            <StatCard
                label={t('templeAchievements.inactiveCount')}
                value={stats.inactive ?? 0}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
        </AppSimpleGrid>
    );
}
