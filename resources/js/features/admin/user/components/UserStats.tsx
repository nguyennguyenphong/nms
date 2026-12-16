import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface UserStatsProps {
    locale: string;
    totalUsers: number;
    totalActive: number;
    totalInactive: number;
    totalLocked: number;
}

export default function UserStats({
    locale,
    totalUsers,
    totalActive,
    totalInactive,
    totalLocked,
}: UserStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalUsers}
            totalActive={totalActive}
            totalHidden={totalInactive}
            totalDeleted={totalLocked}
            labels={{
                total: t('user.stats.total'),
                active: t('user.stats.active'),
                hidden: t('user.stats.inactive'),
                deleted: t('user.stats.locked'),
            }}
        />
    );
}
