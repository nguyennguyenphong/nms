import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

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
                accessor: 'created_at',
                title: t('roleUser.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.created_at || '—',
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
                accessor: 'updated_at',
                title: t('roleUser.table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.updated_at || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('roleUser.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
            {
                accessor: 'actions',
                title: t('roleUser.table.actions'),
                width: 110,
                textAlign: 'center',
                toggleable: false,
                render: (record) => (
                    <Group gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.edit')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.edit')}
                                onClick={() => router.visit(record.urls.show)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        {record.urls.deleteConfirmation ? (
                            <AppTooltip label={t('actions.delete')}>
                                <AppActionIcon
                                    variant="light"
                                    color="red"
                                    aria-label={t('actions.delete')}
                                    onClick={() =>
                                        router.visit(record.urls.deleteConfirmation!)
                                    }
                                >
                                    <Icon name="trash" size={16} />
                                </AppActionIcon>
                            </AppTooltip>
                        ) : null}
                    </Group>
                ),
            },
        ],
        [t],
    );
}
