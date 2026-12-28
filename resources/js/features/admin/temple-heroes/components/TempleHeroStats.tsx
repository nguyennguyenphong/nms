import type { TempleHeroIndexProps } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleHeroStatsProps {
    stats?: TempleHeroIndexProps['stats'];
}

export default function TempleHeroStats({ stats }: TempleHeroStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeHeroes.totalHeroes')}
                value={stats?.total ?? 0}
                color="blue"
                icon={<Icon name="category" size={20} />}
            />
            <StatCard
                label={t('templeHeroes.activeCount')}
                value={stats?.active ?? 0}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeHeroes.inactiveCount')}
                value={stats?.inactive ?? 0}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('templeHeroes.deletedCount')}
                value={stats?.deleted ?? 0}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </AppSimpleGrid>
    );
}
