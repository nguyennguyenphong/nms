import { router } from '@inertiajs/react';
import { Badge, Group, Text } from '@mantine/core';
import type { DataTableSortStatus } from 'mantine-datatable';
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
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable from '@/shared/ui/data-display/DataTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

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
                    <Text fw={500} size="sm" style={{ whiteSpace: 'nowrap' }}>
                        {record.role_name}
                    </Text>
                    {record.is_system && (
                        <Badge
                            size="xs"
                            variant="light"
                            color="indigo"
                            style={{ flexShrink: 0 }}
                        >
                            {t('role.systemBadge')}
                        </Badge>
                    )}
                </Group>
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
    ];

    const additionalColumns: DataTableColumn<RoleItem>[] = [
        {
            accessor: 'description',
            title: t('role.table.description'),
            toggleable: true,
            defaultToggle: false,
            width: 240,
            render: (record) => (
                <Text size="sm" c="dimmed" lineClamp={1}>
                    {record.description || '—'}
                </Text>
            ),
        },
        {
            accessor: 'created_at',
            title: t('role.table.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            width: 170,
            render: (record) => record.created_at || '—',
        },
        {
            accessor: 'created_by_name',
            title: t('role.table.createdBy'),
            toggleable: true,
            defaultToggle: false,
            width: 150,
            render: (record) => record.created_by_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('role.table.updatedAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: true,
            width: 170,
            render: (record) => record.updated_at || '—',
        },
        {
            accessor: 'updated_by_name',
            title: t('role.table.updatedBy'),
            toggleable: true,
            defaultToggle: false,
            width: 150,
            render: (record) => record.updated_by_name || '—',
        },
        {
            accessor: 'actions',
            title: t('role.table.actions'),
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
                    {record.urls.deleteConfirmation && (
                        <AppTooltip label={t('actions.delete')}>
                            <AppActionIcon
                                variant="subtle"
                                color="red"
                                aria-label={t('actions.delete')}
                                onClick={() =>
                                    router.visit(record.urls.deleteConfirmation!)
                                }
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                </Group>
            ),
        },
    ];

    return (
        <DataTable<RoleItem>
            storeColumnsKey="admin-roles-columns-v2"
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
