import type { RoleMenuPermissionIndexProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface RoleMenuPermissionStatsProps {
    stats: RoleMenuPermissionIndexProps['stats'];
}

export default function RoleMenuPermissionStats({
    stats,
}: RoleMenuPermissionStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, xs: 2, xl: 3 }}>
            <StatCard
                label={t('roleMenuPermissions.totalPermissions')}
                value={stats.total ?? 0}
                color="blue"
                icon={<Icon name="shieldCheck" size={20} />}
            />
            <StatCard
                label={t('roleMenuPermissions.activeCount')}
                value={stats.active ?? 0}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('roleMenuPermissions.inactiveCount')}
                value={stats.inactive ?? 0}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
        </AppSimpleGrid>
    );
}
