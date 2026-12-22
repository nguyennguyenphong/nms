import type { VolunteerTeamStatsData } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface VolunteerTeamStatsProps {
    stats: VolunteerTeamStatsData;
}

export default function VolunteerTeamStats({ stats }: VolunteerTeamStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('volunteerTeams.total')}
                value={stats.total ?? 0}
                icon={<Icon name="users" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('volunteerTeams.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="eye" size={20} />}
                color="green"
            />
            <StatCard
                label={t('volunteerTeams.inactiveCount')}
                value={stats.inactive ?? 0}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
            <StatCard
                label={t('volunteerTeams.deletedCount')}
                value={stats.deleted ?? 0}
                icon={<Icon name="trash" size={20} />}
                color="red"
            />
        </AppSimpleGrid>
    );
}
