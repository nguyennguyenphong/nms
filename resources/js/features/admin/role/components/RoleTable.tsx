import { router } from '@inertiajs/react';
import { ActionIcon, Badge, Group, Text } from '@mantine/core';
import type { DataTableColumn, DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role/constants';
import type {
    PaginatedData,
    RoleFilters,
    RoleItem,
    SortDirection,
} from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';

interface RoleTableProps {
    roles: PaginatedData<RoleItem>;
    filters: RoleFilters;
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

export default function RoleTable({
    roles,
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
}: RoleTableProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const perPage = filters.perPage ?? roles.per_page ?? 10;
    const page = filters.page ?? roles.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<RoleItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns: DataTableColumn<RoleItem>[] = [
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
                    {record.is_system && (
                        <Badge size="xs" variant="light" color="indigo">
                            {t('role.systemBadge')}
                        </Badge>
                    )}
                </Group>
            ),
        },
        {
            accessor: 'description',
            title: t('role.table.description'),
            render: (record) => (
                <Text size="sm" c="dimmed" lineClamp={1}>
                    {record.description || '—'}
                </Text>
            ),
        },
        {
            accessor: 'users_count',
            title: t('role.table.usersCount'),
            textAlign: 'center',
            width: 110,
            render: (record) => numberFormat.format(record.users_count),
        },
        {
            accessor: 'permissions_count',
            title: t('role.table.permissionsCount'),
            textAlign: 'center',
            width: 120,
            render: (record) => numberFormat.format(record.permissions_count),
        },
        {
            accessor: 'is_active',
            title: t('role.table.isActive'),
            sortable: true,
            width: 130,
            render: (record) => (
                <Badge
                    variant="light"
                    color={record.is_active ? 'green' : 'gray'}
                    size="sm"
                >
                    {record.is_active ? t('status.active') : t('status.inactive')}
                </Badge>
            ),
        },
        {
            accessor: 'updated_at',
            title: t('role.table.updatedAt'),
            sortable: true,
            width: 165,
            render: (record) => record.updated_at || '—',
        },
        {
            accessor: 'actions',
            title: t('role.table.actions'),
            width: 100,
            textAlign: 'right',
            render: (record) => (
                <Group gap="xs" justify="flex-end" wrap="nowrap">
                    <ActionIcon
                        variant="subtle"
                        color="blue"
                        aria-label={t('actions.view')}
                        onClick={() => router.visit(record.urls.show)}
                    >
                        <Icon name="eye" size={16} />
                    </ActionIcon>
                    {record.urls.deleteConfirmation && (
                        <ActionIcon
                            variant="subtle"
                            color="red"
                            aria-label={t('actions.delete')}
                            onClick={() =>
                                router.visit(record.urls.deleteConfirmation!)
                            }
                        >
                            <Icon name="trash" size={16} />
                        </ActionIcon>
                    )}
                </Group>
            ),
        },
    ];

    const additionalColumns: DataTableColumn<RoleItem>[] = [
        {
            accessor: 'created_at',
            title: t('role.table.createdAt'),
            sortable: true,
            render: (record) => record.created_at || '—',
        },
        {
            accessor: 'created_by_name',
            title: t('role.table.createdBy'),
            render: (record) => record.created_by_name || '—',
        },
        {
            accessor: 'updated_by_name',
            title: t('role.table.updatedBy'),
            render: (record) => record.updated_by_name || '—',
        },
    ];

    return (
        <DataTable<RoleItem>
            storeColumnsKey="admin-roles-columns-v1"
            records={roles.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('role.table.emptyTitle')}
            emptyDescription={t('role.table.emptyDescription')}
            search={{
                value: search,
                label: t('role.table.search'),
                placeholder: t('role.table.placeholderSearch'),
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
                page: roles.current_page,
                onPageChange,
                totalRecords: roles.total,
                recordsPerPage: roles.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
