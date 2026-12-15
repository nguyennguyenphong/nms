import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface BuddhistStatsProps {
    locale: string;
    totalRecords: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function BuddhistStats({
    locale,
    totalRecords,
    totalActive,
    totalHidden,
    totalDeleted,
}: BuddhistStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalRecords}
            totalActive={totalActive}
            totalHidden={totalHidden}
            totalDeleted={totalDeleted}
            labels={{
                total: t('buddhist.stats.total'),
                active: t('buddhist.stats.active'),
                hidden: t('buddhist.stats.hidden'),
                deleted: t('buddhist.stats.deleted'),
            }}
        />
    );
}
