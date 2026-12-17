import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/permission-role/constants';
import {
    usePermissionRoleAdditionalColumns,
    usePermissionRoleColumns,
} from '@/features/admin/permission-role/hooks';
import type {
    PaginatedData,
    PermissionRoleFilters,
    PermissionRoleItem,
    SortDirection,
} from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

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
    locale: _locale,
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
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? permissionRoles.per_page ?? 10;
    const page = filters.page ?? permissionRoles.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<PermissionRoleItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = usePermissionRoleColumns({ page, perPage });
    const additionalColumns = usePermissionRoleAdditionalColumns();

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
