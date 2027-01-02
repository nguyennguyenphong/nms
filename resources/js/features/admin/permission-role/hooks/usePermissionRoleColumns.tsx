import { Link } from '@inertiajs/react';
import { Anchor, Badge, Stack, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { PermissionRoleItem } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function usePermissionRoleColumns(): DataTableColumn<PermissionRoleItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'role_name',
                title: t('permissionRole.table.role'),
                sortable: true,
                render: (record) =>
                    record.role_show_url ? (
                        <Anchor
                            component={Link}
                            href={record.role_show_url}
                            size="sm"
                            fw={500}
                            onClick={(e) => e.stopPropagation()}
                        >
                            {record.role_name}
                        </Anchor>
                    ) : (
                        <Text fw={500} size="sm">
                            {record.role_name}
                        </Text>
                    ),
            },
            {
                accessor: 'permission_name',
                title: t('permissionRole.table.permission'),
                sortable: true,
                render: (record) => (
                    <Stack gap={2}>
                        {record.permission_show_url ? (
                            <Anchor
                                component={Link}
                                href={record.permission_show_url}
                                size="sm"
                                fw={500}
                                onClick={(e) => e.stopPropagation()}
                            >
                                {record.permission_name}
                            </Anchor>
                        ) : (
                            <Text fw={500} size="sm">
                                {record.permission_name}
                            </Text>
                        )}
                        {record.permission_resource && record.permission_action ? (
                            <Text size="xs" c="dimmed">
                                {`${record.permission_resource}.${record.permission_action}`}
                            </Text>
                        ) : null}
                    </Stack>
                ),
            },
            {
                accessor: 'is_active',
                title: t('permissionRole.table.isActive'),
                sortable: true,
                width: 140,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_active ? 'green' : 'gray'}
                        size="sm"
                    >
                        {record.is_active
                            ? t('permissionRole.stats.active')
                            : t('permissionRole.stats.inactive')}
                    </Badge>
                ),
            },
        ],
        [t],
    );
}
