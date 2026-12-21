import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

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
                accessor: 'created_at',
                title: t('permission.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.created_at || '—',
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
                accessor: 'updated_at',
                title: t('permission.table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.updated_at || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('permission.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
            {
                accessor: 'actions',
                title: t('permission.table.actions'),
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
