import type { FaqIndexProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface FaqStatsProps {
    stats?: FaqIndexProps['stats'];
}

export default function FaqStats({ stats }: FaqStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('faqs.totalFaqs')}
                value={stats?.total ?? 0}
                color="blue"
                icon={<Icon name="help" size={20} />}
            />
            <StatCard
                label={t('faqs.activeCount')}
                value={stats?.active ?? 0}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('faqs.inactiveCount')}
                value={stats?.inactive ?? 0}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('faqs.deletedCount')}
                value={stats?.deleted ?? 0}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </AppSimpleGrid>
    );
}
