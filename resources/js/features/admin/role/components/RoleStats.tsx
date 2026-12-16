import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useTranslation } from '@/shared/i18n';

interface RoleStatsProps {
    locale: string;
    totalRoles: number;
    activeRoles: number;
    inactiveRoles: number;
    systemRoles: number;
}

export default function RoleStats({
    locale,
    totalRoles,
    activeRoles,
    inactiveRoles,
    systemRoles,
}: RoleStatsProps) {
    const { t } = useTranslation();

    return (
        <CategoryStatsGrid
            locale={locale}
            totalCategories={totalRoles}
            totalActive={activeRoles}
            totalHidden={inactiveRoles}
            totalDeleted={systemRoles}
            labels={{
                total: t('role.stats.total'),
                active: t('role.stats.active'),
                hidden: t('role.stats.inactive'),
                deleted: t('role.stats.system'),
            }}
        />
    );
}
