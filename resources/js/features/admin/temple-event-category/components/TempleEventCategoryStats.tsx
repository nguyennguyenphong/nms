import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface TempleEventCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleEventCategoryStats(props: TempleEventCategoryStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            {...props}
            labels={{
                total: t('templeEventCategory.totalCategories'),
                active: t('templeEventCategory.activeCount'),
                hidden: t('templeEventCategory.hiddenCount'),
                deleted: t('templeEventCategory.deletedCount'),
            }}
        />
    );
}
