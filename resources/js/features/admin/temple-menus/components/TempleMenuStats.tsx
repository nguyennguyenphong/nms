import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

import type { TempleMenuIndexProps } from '@/features/admin/temple-menus/types';

interface TempleMenuStatsProps {
    stats: TempleMenuIndexProps['stats'];
}

export default function TempleMenuStats({ stats }: TempleMenuStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 3 }} spacing="md">
            <StatCard
                label={t('templeMenus.totalMenus')}
                value={stats.total ?? 0}
                color="blue"
                icon={<Icon name="menu2" size={20} />}
            />
            <StatCard
                label={t('templeMenus.activeCount')}
                value={stats.active ?? 0}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeMenus.inactiveCount')}
                value={stats.inactive ?? 0}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
        </SimpleGrid>
    );
}
