import { useMemo } from 'react';

import type { PermissionRoleItem } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function usePermissionRoleAdditionalColumns(): DataTableColumn<PermissionRoleItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'created_by_name',
                title: t('permissionRole.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('permissionRole.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
        ],
        [t],
    );
}
