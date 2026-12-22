import type { TempleWebAnnouncementStatsData } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleWebAnnouncementStatsProps {
    stats: TempleWebAnnouncementStatsData;
}

export default function TempleWebAnnouncementStats({
    stats,
}: TempleWebAnnouncementStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 2, md: 4 }} spacing="md">
            <StatCard
                label={t('templeWebAnnouncements.total')}
                value={stats.total ?? 0}
                icon={<Icon name="bell" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('templeWebAnnouncements.published')}
                value={stats.published ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('templeWebAnnouncements.pinned')}
                value={stats.pinned ?? 0}
                icon={<Icon name="announcement" size={20} />}
                color="orange"
            />
            <StatCard
                label={t('templeWebAnnouncements.dispatched')}
                value={stats.dispatched ?? 0}
                icon={<Icon name="send" size={20} />}
                color="violet"
            />
        </AppSimpleGrid>
    );
}
