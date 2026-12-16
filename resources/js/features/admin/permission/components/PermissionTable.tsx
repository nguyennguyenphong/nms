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
} from '@/features/admin/permission/constants';
import type {
    PaginatedData,
    PermissionFilters,
    PermissionItem,
    SortDirection,
} from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable from '@/shared/ui/data-display/DataTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface PermissionTableProps {
    permissions: PaginatedData<PermissionItem>;
    filters: PermissionFilters;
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

export default function PermissionTable({
    permissions,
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
}: PermissionTableProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const perPage = filters.perPage ?? permissions.per_page ?? 10;
    const page = filters.page ?? permissions.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<PermissionItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns: DataTableColumn<PermissionItem>[] = [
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
    ];

    const additionalColumns: DataTableColumn<PermissionItem>[] = [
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
        <DataTable<PermissionItem>
            storeColumnsKey="admin-permissions-columns-v2"
            records={permissions.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('permission.table.emptyTitle')}
            emptyDescription={t('permission.table.emptyDescription')}
            search={{
                value: search,
                label: t('permission.table.search'),
                placeholder: t('permission.table.placeholderSearch'),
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
                page: permissions.current_page,
                onPageChange,
                totalRecords: permissions.total,
                recordsPerPage: permissions.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
