import { Link } from '@inertiajs/react';
import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge, StatusBadge } from '@/shared/ui';

export function useRoleMenuPermissionColumns(): DataTableColumn<RoleMenuPermissionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'role_id',
                title: t('roleMenuPermissions.role'),
                sortable: true,
                render: (record) =>
                    record.role_url ? (
                        <Link
                            href={record.role_url}
                            style={{
                                fontWeight: 600,
                                color: 'var(--mantine-color-blue-6)',
                                textDecoration: 'none',
                            }}
                        >
                            {record.role_name ?? `#${record.role_id}`}
                        </Link>
                    ) : (
                        (record.role_name ?? `#${record.role_id}`)
                    ),
            },
            {
                accessor: 'menu_id',
                title: t('roleMenuPermissions.menu'),
                sortable: true,
                render: (record) =>
                    record.menu_url ? (
                        <Link
                            href={record.menu_url}
                            style={{
                                fontWeight: 500,
                                color: 'var(--mantine-color-blue-6)',
                                textDecoration: 'none',
                            }}
                        >
                            {record.menu_title ?? `#${record.menu_id}`}
                        </Link>
                    ) : (
                        (record.menu_title ?? `#${record.menu_id}`)
                    ),
            },
            {
                accessor: 'can_view',
                title: t('roleMenuPermissions.canView'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <AppBadge color={record.can_view ? 'blue' : 'gray'}>
                        {record.can_view
                            ? t('roleMenuPermissions.yes')
                            : t('roleMenuPermissions.no')}
                    </AppBadge>
                ),
            },
            {
                accessor: 'is_active',
                title: t('roleMenuPermissions.status'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('roleMenuPermissions.active'),
                            inactive: t('roleMenuPermissions.inactive'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
