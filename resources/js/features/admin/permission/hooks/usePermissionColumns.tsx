import { Link } from '@inertiajs/react';
import { Anchor, Badge, Group, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UsePermissionColumnsOptions {
    page: number;
    perPage: number;
}

export function usePermissionColumns({
    page,
    perPage,
}: UsePermissionColumnsOptions): DataTableColumn<PermissionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('permission.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'permission_name',
                title: t('permission.table.permissionName'),
                sortable: true,
                render: (record) => (
                    <Text fw={500} size="sm">
                        {record.permission_name}
                    </Text>
                ),
            },
            {
                accessor: 'roles',
                title: t('permission.table.rolesCount'),
                width: 200,
                render: (record) => {
                    if (!Array.isArray(record.roles) || record.roles.length === 0) {
                        return '—';
                    }

                    return (
                        <Group gap={6} wrap="wrap">
                            {record.roles.map((role, index) => (
                                <span key={role.id}>
                                    <Anchor
                                        component={Link}
                                        href={role.show_url}
                                        size="sm"
                                        fw={500}
                                        onClick={(e) => e.stopPropagation()}
                                    >
                                        {role.role_name}
                                    </Anchor>
                                    {index < record.roles.length - 1 ? ',' : ''}
                                </span>
                            ))}
                        </Group>
                    );
                },
            },
            {
                accessor: 'resource',
                title: t('permission.table.resource'),
                sortable: true,
                render: (record) => (
                    <Badge variant="light" color="blue" size="sm">
                        {record.resource}
                    </Badge>
                ),
            },
            {
                accessor: 'action',
                title: t('permission.table.action'),
                sortable: true,
                render: (record) => (
                    <Badge variant="outline" color="teal" size="sm">
                        {record.action}
                    </Badge>
                ),
            },
            {
                accessor: 'is_active',
                title: t('permission.table.isActive'),
                sortable: true,
                width: 140,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_active ? 'green' : 'gray'}
                        size="sm"
                    >
                        {record.is_active
                            ? t('permission.stats.active')
                            : t('permission.stats.inactive')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
