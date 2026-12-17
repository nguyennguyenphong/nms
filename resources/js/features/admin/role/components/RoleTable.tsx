import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role/constants';
import { useRoleAdditionalColumns, useRoleColumns } from '@/features/admin/role/hooks';
import type {
    PaginatedData,
    RoleFilters,
    RoleItem,
    SortDirection,
} from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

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
}: RoleTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? roles.per_page ?? 10;
    const page = filters.page ?? roles.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<RoleItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = useRoleColumns({ page, perPage });
    const additionalColumns = useRoleAdditionalColumns();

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
