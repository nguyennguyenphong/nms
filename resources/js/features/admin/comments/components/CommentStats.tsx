import type { CommentIndexProps } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface CommentStatsProps {
    stats?: CommentIndexProps['stats'];
}

export default function CommentStats({ stats }: CommentStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('comments.totalComments')}
                value={stats?.total ?? 0}
                color="blue"
                icon={<Icon name="messageDots" size={20} />}
            />
            <StatCard
                label={t('comments.approvedCount')}
                value={stats?.approved ?? 0}
                color="green"
                icon={<Icon name="check" size={20} />}
            />
            <StatCard
                label={t('comments.spamCount')}
                value={stats?.spam ?? 0}
                color="red"
                icon={<Icon name="alertTriangle" size={20} />}
            />
            <StatCard
                label={t('comments.deletedCount')}
                value={stats?.deleted ?? 0}
                color="gray"
                icon={<Icon name="trash" size={20} />}
            />
        </AppSimpleGrid>
    );
}
