import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface EmailSubscriberStatsProps {
    locale: string;
    totalRecords: number;
    totalActive: number;
    totalPending: number;
    totalUnsubscribed: number;
}

export default function EmailSubscriberStats({
    locale,
    totalRecords,
    totalActive,
    totalPending,
    totalUnsubscribed,
}: EmailSubscriberStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalRecords}
            totalActive={totalActive}
            totalHidden={totalPending}
            totalDeleted={totalUnsubscribed}
            labels={{
                total: t('emailSubscriber.stats.total'),
                active: t('emailSubscriber.stats.active'),
                hidden: t('emailSubscriber.stats.pending'),
                deleted: t('emailSubscriber.stats.unsubscribed'),
            }}
        />
    );
}
