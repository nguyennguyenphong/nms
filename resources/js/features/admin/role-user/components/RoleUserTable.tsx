import { router } from '@inertiajs/react';
import { Badge, Group, Stack, Text } from '@mantine/core';
import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role-user/constants';
import type {
    PaginatedData,
    RoleUserFilters,
    RoleUserItem,
    SortDirection,
} from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable from '@/shared/ui/data-display/DataTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface RoleUserTableProps {
    roleUsers: PaginatedData<RoleUserItem>;
    filters: RoleUserFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: SortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function RoleUserTable({
    roleUsers,
    filters,
    locale,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: RoleUserTableProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const perPage = filters.perPage ?? roleUsers.per_page ?? 10;
    const page = filters.page ?? roleUsers.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<RoleUserItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns: DataTableColumn<RoleUserItem>[] = [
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
            render: (record) => (
                <Stack gap={2}>
                    <Text fw={500} size="sm">
                        {record.user_name || '—'}
                    </Text>
                    {record.user_email && (
                        <Text size="xs" c="dimmed">
                            {record.user_email}
                        </Text>
                    )}
                </Stack>
            ),
        },
        {
            accessor: 'role_name',
            title: t('roleUser.table.role'),
            render: (record) => (
                <Badge variant="light" color="indigo" size="sm">
                    {record.role_name || '—'}
                </Badge>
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
    ];

    const additionalColumns: DataTableColumn<RoleUserItem>[] = [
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
                    <AppTooltip label={t('actions.delete')}>
                        <AppActionIcon
                            variant="subtle"
                            color="red"
                            aria-label={t('actions.delete')}
                            onClick={() => router.visit(record.urls.deleteConfirmation)}
                        >
                            <Icon name="trash" size={16} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];

    return (
        <DataTable<RoleUserItem>
            storeColumnsKey="admin-role-users-columns-v2"
            records={roleUsers.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('roleUser.table.emptyTitle')}
            emptyDescription={t('roleUser.table.emptyDescription')}
            search={{
                value: search,
                label: t('roleUser.table.search'),
                placeholder: t('roleUser.table.placeholderSearch'),
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch: onSearchSubmit,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onResetFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(nextStatus) => {
                const mapped =
                    SORT_ACCESSOR_TO_QUERY[String(nextStatus.columnAccessor)] ??
                    DEFAULT_SORT_BY;
                onSortChange(mapped, nextStatus.direction);
            }}
            pagination={{
                page: roleUsers.current_page,
                onPageChange,
                totalRecords: roleUsers.total,
                recordsPerPage: roleUsers.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
