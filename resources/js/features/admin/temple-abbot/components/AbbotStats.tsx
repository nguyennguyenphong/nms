import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface AbbotStatsProps {
    locale: string;
    totalRecords: number;
    totalCurrent: number;
    totalHidden: number;
    totalDeletedData: number;
}

export default function AbbotStats({
    locale,
    totalRecords,
    totalCurrent,
    totalHidden,
    totalDeletedData,
}: AbbotStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalRecords}
            totalActive={totalCurrent}
            totalHidden={totalHidden}
            totalDeleted={totalDeletedData}
            labels={{
                total: t('templeAbbot.stats.total'),
                active: t('templeAbbot.stats.current'),
                hidden: t('templeAbbot.stats.hidden'),
                deleted: t('templeAbbot.stats.deleted'),
            }}
        />
    );
}
