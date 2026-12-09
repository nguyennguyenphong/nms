import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface TempleNotificationCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleNotificationCategoryStats(
    props: TempleNotificationCategoryStatsProps,
) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            {...props}
            labels={{
                total: t('templeNotificationCategory.totalCategories'),
                active: t('templeNotificationCategory.activeCount'),
                hidden: t('templeNotificationCategory.hiddenCount'),
                deleted: t('templeNotificationCategory.deletedCount'),
            }}
        />
    );
}
