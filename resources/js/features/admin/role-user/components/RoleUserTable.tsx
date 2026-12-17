import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role-user/constants';
import {
    useRoleUserAdditionalColumns,
    useRoleUserColumns,
} from '@/features/admin/role-user/hooks';
import type {
    PaginatedData,
    RoleUserFilters,
    RoleUserItem,
    SortDirection,
} from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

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
}: RoleUserTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? roleUsers.per_page ?? 10;
    const page = filters.page ?? roleUsers.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortStatus: DataTableSortStatus<RoleUserItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = useRoleUserColumns({ page, perPage });
    const additionalColumns = useRoleUserAdditionalColumns();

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
