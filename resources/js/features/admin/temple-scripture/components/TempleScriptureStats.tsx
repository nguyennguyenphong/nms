import { SimpleGrid } from '@mantine/core';

import type { TempleScriptureStats as TempleScriptureStatsData } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleScriptureStatsProps {
    stats: TempleScriptureStatsData;
}

export default function TempleScriptureStats({ stats }: TempleScriptureStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, sm: 2, lg: 5 }} spacing="md">
            <StatCard
                label={t('templeScripture.totalScriptures')}
                value={stats.total}
                icon={<Icon name="book" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeScripture.publicCount')}
                value={stats.active}
                icon={<Icon name="eye" size={20} />}
                color="teal"
            />
            <StatCard
                label={t('templeScripture.hiddenCount')}
                value={stats.hidden}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
            <StatCard
                label={t('templeScripture.deletedCount')}
                value={stats.deleted}
                icon={<Icon name="trash" size={20} />}
                color="red"
            />
            <StatCard
                label={t('templeScripture.totalDownloads')}
                value={stats.totalDownloads}
                icon={<Icon name="download" size={20} />}
                color="indigo"
            />
        </SimpleGrid>
    );
}
