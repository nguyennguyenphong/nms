import { useMemo } from 'react';

import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useRoleUserAdditionalColumns(): DataTableColumn<RoleUserItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'assigned_at',
                title: t('roleUser.table.assignedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.assigned_at || '—',
            },
            {
                accessor: 'assigned_by_name',
                title: t('roleUser.table.assignedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.assigned_by_name || '—',
            },
            {
                accessor: 'revoked_at',
                title: t('roleUser.table.revokedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.revoked_at || '—',
            },
            {
                accessor: 'revoked_by_name',
                title: t('roleUser.table.revokedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.revoked_by_name || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('roleUser.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('roleUser.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
        ],
        [t],
    );
}
