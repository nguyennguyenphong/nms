import { useMemo } from 'react';

import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function usePermissionAdditionalColumns(): DataTableColumn<PermissionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'description',
                title: t('permission.table.description'),
                toggleable: true,
                defaultToggle: false,
                width: 240,
                render: (record) => record.description || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('permission.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('permission.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
        ],
        [t],
    );
}
