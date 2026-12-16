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
} from '@/features/admin/permission-role/constants';
import type {
    PaginatedData,
    PermissionRoleFilters,
    PermissionRoleItem,
    SortDirection,
} from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable from '@/shared/ui/data-display/DataTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface PermissionRoleTableProps {
    permissionRoles: PaginatedData<PermissionRoleItem>;
    filters: PermissionRoleFilters;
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

export default function PermissionRoleTable({
    permissionRoles,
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
}: PermissionRoleTableProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const perPage = filters.perPage ?? permissionRoles.per_page ?? 10;
    const page = filters.page ?? permissionRoles.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<PermissionRoleItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns: DataTableColumn<PermissionRoleItem>[] = [
        {
            accessor: 'index',
            title: t('permissionRole.table.index'),
            width: 68,
            textAlign: 'center',
            render: (_record, index) => (page - 1) * perPage + index + 1,
        },
        {
            accessor: 'role_name',
            title: t('permissionRole.table.role'),
            render: (record) => (
                <Badge variant="light" color="indigo" size="sm">
                    {record.role_name || '—'}
                </Badge>
            ),
        },
        {
            accessor: 'permission_name',
            title: t('permissionRole.table.permission'),
            render: (record) => (
                <Stack gap={2}>
                    <Text fw={500} size="sm">
                        {record.permission_name || '—'}
                    </Text>
                    {record.permission_resource && record.permission_action && (
                        <Text size="xs" c="dimmed">
                            {record.permission_resource}.{record.permission_action}
                        </Text>
                    )}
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
    ];

    const additionalColumns: DataTableColumn<PermissionRoleItem>[] = [
        {
            accessor: 'created_at',
            title: t('permissionRole.table.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            width: 170,
            render: (record) => record.created_at || '—',
        },
        {
            accessor: 'created_by_name',
            title: t('permissionRole.table.createdBy'),
            toggleable: true,
            defaultToggle: false,
            width: 150,
            render: (record) => record.created_by_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('permissionRole.table.updatedAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: true,
            width: 170,
            render: (record) => record.updated_at || '—',
        },
        {
            accessor: 'updated_by_name',
            title: t('permissionRole.table.updatedBy'),
            toggleable: true,
            defaultToggle: false,
            width: 150,
            render: (record) => record.updated_by_name || '—',
        },
        {
            accessor: 'actions',
            title: t('permissionRole.table.actions'),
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
        <DataTable<PermissionRoleItem>
            storeColumnsKey="admin-permission-roles-columns-v2"
            records={permissionRoles.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('permissionRole.table.emptyTitle')}
            emptyDescription={t('permissionRole.table.emptyDescription')}
            search={{
                value: search,
                label: t('permissionRole.table.search'),
                placeholder: t('permissionRole.table.placeholderSearch'),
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
                page: permissionRoles.current_page,
                onPageChange,
                totalRecords: permissionRoles.total,
                recordsPerPage: permissionRoles.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
