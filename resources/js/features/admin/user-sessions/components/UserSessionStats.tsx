import type { UserSessionIndexProps } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface UserSessionStatsProps {
    stats: UserSessionIndexProps['stats'];
}

export default function UserSessionStats({ stats }: UserSessionStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
            <StatCard
                label={t('userSessions.totalSessions')}
                value={stats.total ?? 0}
                icon={<Icon name="lockCheck" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('userSessions.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('userSessions.suspiciousCount')}
                value={stats.suspicious ?? 0}
                icon={<Icon name="shield" size={20} />}
                color="red"
            />
        </AppSimpleGrid>
    );
}
