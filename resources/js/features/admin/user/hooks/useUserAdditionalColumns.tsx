import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { UserItem } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useUserAdditionalColumns(): DataTableColumn<UserItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'phone',
                title: t('user.table.phone'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.phone || '—',
            },
            {
                accessor: 'roles',
                title: t('user.table.roles'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (row) => {
                    if (!Array.isArray(row.roles) || row.roles.length === 0) {
                        return '—';
                    }

                    return (
                        <Group gap={4} wrap="wrap">
                            {row.roles.map((role) => (
                                <Badge key={role} variant="dot" color="blue" size="xs">
                                    {role}
                                </Badge>
                            ))}
                        </Group>
                    );
                },
            },
            {
                accessor: 'two_factor_enabled',
                title: t('user.table.twoFactorEnabled'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 155,
                render: (row) => (
                    <Badge
                        variant="light"
                        color={row.two_factor_enabled ? 'teal' : 'gray'}
                        size="sm"
                    >
                        {row.two_factor_enabled
                            ? t('user.twoFactorStatuses.enabled')
                            : t('user.twoFactorStatuses.disabled')}
                    </Badge>
                ),
            },
            {
                accessor: 'last_login_at',
                title: t('user.table.lastLoginAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (row) => row.last_login_at || '—',
            },
            {
                accessor: 'locked_until',
                title: t('user.table.lockedUntil'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (row) => row.locked_until || '—',
            },
            {
                accessor: 'created_name',
                title: t('user.table.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.created_name || '—',
            },
            {
                accessor: 'updated_name',
                title: t('user.table.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.updated_name || '—',
            },
        ],
        [t],
    );
}
