import { useMemo } from 'react';

import type { RoleItem } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useRoleAdditionalColumns(): DataTableColumn<RoleItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'description',
                title: t('role.table.description'),
                toggleable: true,
                defaultToggle: false,
                width: 240,
                render: (record) => record.description || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('role.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('role.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
        ],
        [t],
    );
}
