import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface TempleNewsStatsProps {
    locale: string;
    totalNews: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleNewsStats({
    locale,
    totalNews,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleNewsStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalNews}
            totalActive={totalActive}
            totalHidden={totalHidden}
            totalDeleted={totalDeleted}
            labels={{
                total: t('templeNews.totalNews'),
                active: t('templeNews.activeCount'),
                hidden: t('templeNews.hiddenCount'),
                deleted: t('templeNews.deletedCount'),
            }}
        />
    );
}
