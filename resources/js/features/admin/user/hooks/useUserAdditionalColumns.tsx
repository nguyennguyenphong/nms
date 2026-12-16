import { router } from '@inertiajs/react';
import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { UserItem } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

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
                accessor: 'created_at',
                title: t('user.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (row) => row.created_at || '—',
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
                accessor: 'updated_at',
                title: t('user.table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (row) => row.updated_at || '—',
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
            {
                accessor: 'actions',
                title: t('user.table.actions'),
                width: 110,
                textAlign: 'center',
                toggleable: false,
                render: (row) => (
                    <Group gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.edit')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.edit')}
                                onClick={() => router.visit(row.detail_url)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')}>
                            <AppActionIcon
                                variant="subtle"
                                color="red"
                                aria-label={t('actions.delete')}
                                onClick={() => router.visit(row.delete_confirmation_url)}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t],
    );
}
