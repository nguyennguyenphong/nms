import { Link } from '@inertiajs/react';
import { Anchor, Badge, Stack, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseRoleUserColumnsOptions {
    page: number;
    perPage: number;
}

export function useRoleUserColumns({
    page,
    perPage,
}: UseRoleUserColumnsOptions): DataTableColumn<RoleUserItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('roleUser.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'user_name',
                title: t('roleUser.table.user'),
                sortable: true,
                render: (record) => (
                    <Stack gap={2}>
                        {record.user_show_url ? (
                            <Anchor
                                component={Link}
                                href={record.user_show_url}
                                size="sm"
                                fw={500}
                                onClick={(e) => e.stopPropagation()}
                            >
                                {record.user_name}
                            </Anchor>
                        ) : (
                            <Text fw={500} size="sm">
                                {record.user_name}
                            </Text>
                        )}
                        {record.user_email ? (
                            <Text size="xs" c="dimmed">
                                {record.user_email}
                            </Text>
                        ) : null}
                    </Stack>
                ),
            },
            {
                accessor: 'role_name',
                title: t('roleUser.table.role'),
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
                accessor: 'is_active',
                title: t('roleUser.table.isActive'),
                sortable: true,
                width: 140,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_active ? 'green' : 'orange'}
                        size="sm"
                    >
                        {record.is_active
                            ? t('roleUser.statuses.active')
                            : t('roleUser.statuses.revoked')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
