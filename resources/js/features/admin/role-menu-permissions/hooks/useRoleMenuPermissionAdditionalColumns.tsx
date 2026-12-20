import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge } from '@/shared/ui';

export function useRoleMenuPermissionAdditionalColumns(): DataTableColumn<RoleMenuPermissionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'guard_name',
                title: t('roleMenuPermissions.guardName'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => (
                    <AppBadge>{record.guard_name ?? '—'}</AppBadge>
                ),
            },
            {
                accessor: 'created_by_name',
                title: t('roleMenuPermissions.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_by_name ?? '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('roleMenuPermissions.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.updated_by_name ?? '—',
            },
        ],
        [t],
    );
}
