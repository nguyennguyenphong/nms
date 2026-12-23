import type { VolunteerAssignmentStatsData } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface VolunteerAssignmentStatsProps {
    stats: VolunteerAssignmentStatsData;
}

export default function VolunteerAssignmentStats({
    stats,
}: VolunteerAssignmentStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('volunteerAssignments.total')}
                value={stats.total ?? 0}
                icon={<Icon name="clipboardList" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('volunteerAssignments.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="clock" size={20} />}
                color="cyan"
            />
            <StatCard
                label={t('volunteerAssignments.completedCount')}
                value={stats.completed ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('volunteerAssignments.cancelledCount')}
                value={stats.cancelled ?? 0}
                icon={<Icon name="x" size={20} />}
                color="gray"
            />
        </AppSimpleGrid>
    );
}
