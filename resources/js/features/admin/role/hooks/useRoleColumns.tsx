import { Badge, Group, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { RoleItem } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseRoleColumnsOptions {
    page: number;
    perPage: number;
}

export function useRoleColumns({
    page,
    perPage,
}: UseRoleColumnsOptions): DataTableColumn<RoleItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('role.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'role_name',
                title: t('role.table.roleName'),
                sortable: true,
                render: (record) => (
                    <Group gap="xs" wrap="nowrap">
                        <Text fw={500} size="sm">
                            {record.role_name}
                        </Text>
                        {record.is_system ? (
                            <Badge
                                variant="light"
                                color="indigo"
                                size="xs"
                                style={{ flexShrink: 0 }}
                            >
                                {t('role.systemBadge')}
                            </Badge>
                        ) : null}
                    </Group>
                ),
            },
            {
                accessor: 'users_count',
                title: t('role.table.usersCount'),
                width: 110,
                textAlign: 'center',
                render: (record) => record.users_count,
            },
            {
                accessor: 'permissions_count',
                title: t('role.table.permissionsCount'),
                width: 120,
                textAlign: 'center',
                render: (record) => record.permissions_count,
            },
            {
                accessor: 'is_active',
                title: t('role.table.isActive'),
                sortable: true,
                width: 140,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_active ? 'green' : 'gray'}
                        size="sm"
                    >
                        {record.is_active ? t('role.stats.active') : t('role.stats.inactive')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
