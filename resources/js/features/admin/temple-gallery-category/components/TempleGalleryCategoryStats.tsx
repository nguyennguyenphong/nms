import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface TempleGalleryCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleGalleryCategoryStats(
    props: TempleGalleryCategoryStatsProps,
) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            {...props}
            labels={{
                total: t('templeGalleryCategory.totalCategories'),
                active: t('templeGalleryCategory.activeCount'),
                hidden: t('templeGalleryCategory.hiddenCount'),
                deleted: t('templeGalleryCategory.deletedCount'),
            }}
        />
    );
}
