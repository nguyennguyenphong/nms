import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface TempleNewsCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleNewsCategoryStats(props: TempleNewsCategoryStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            {...props}
            labels={{
                total: t('templeNewsCategory.totalCategories'),
                active: t('templeNewsCategory.activeCount'),
                hidden: t('templeNewsCategory.hiddenCount'),
                deleted: t('templeNewsCategory.deletedCount'),
            }}
        />
    );
}
