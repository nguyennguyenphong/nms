import type { TempleTagIndexProps } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleTagStatsProps {
    stats: TempleTagIndexProps['stats'];
}

export default function TempleTagStats({ stats }: TempleTagStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }}>
            <StatCard
                label={t('templeTags.totalTags')}
                value={stats.total ?? 0}
                icon={<Icon name="tag" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeTags.inUseCount')}
                value={stats.inUse ?? 0}
                icon={<Icon name="check" size={20} />}
                color="teal"
            />
            <StatCard
                label={t('templeTags.unusedCount')}
                value={stats.unused ?? 0}
                icon={<Icon name="folder" size={20} />}
                color="gray"
            />
        </AppSimpleGrid>
    );
}
