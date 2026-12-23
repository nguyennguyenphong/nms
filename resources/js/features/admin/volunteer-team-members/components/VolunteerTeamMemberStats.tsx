import type { VolunteerTeamMemberStatsData } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface VolunteerTeamMemberStatsProps {
    stats: VolunteerTeamMemberStatsData;
}

export default function VolunteerTeamMemberStats({
    stats,
}: VolunteerTeamMemberStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('volunteerTeamMembers.total')}
                value={stats.total ?? 0}
                icon={<Icon name="users" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('volunteerTeamMembers.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="eye" size={20} />}
                color="green"
            />
            <StatCard
                label={t('volunteerTeamMembers.inactiveCount')}
                value={stats.inactive ?? 0}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
            <StatCard
                label={t('volunteerTeamMembers.leftCount')}
                value={stats.left ?? 0}
                icon={<Icon name="logout" size={20} />}
                color="orange"
            />
        </AppSimpleGrid>
    );
}
