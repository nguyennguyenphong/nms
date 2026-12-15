import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface MonasticStatsProps {
    locale: string;
    totalRecords: number;
    totalCurrent: number;
    totalHidden: number;
    totalDeletedData: number;
}

export default function MonasticStats({
    locale,
    totalRecords,
    totalCurrent,
    totalHidden,
    totalDeletedData,
}: MonasticStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalRecords}
            totalActive={totalCurrent}
            totalHidden={totalHidden}
            totalDeleted={totalDeletedData}
            labels={{
                total: t('monastic.stats.total'),
                active: t('monastic.stats.current'),
                hidden: t('monastic.stats.hidden'),
                deleted: t('monastic.stats.deleted'),
            }}
        />
    );
}
