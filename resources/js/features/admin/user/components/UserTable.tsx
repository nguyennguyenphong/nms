import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/user/constants';
import {
    useUserAdditionalColumns,
    useUserColumns,
} from '@/features/admin/user/hooks';
import type {
    PaginatedData,
    UserFilters,
    UserItem,
    UserSortDirection,
} from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface UserTableProps {
    users: PaginatedData<UserItem>;
    filters: UserFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (accessor: string, direction: UserSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function UserTable({
    users,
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
}: UserTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const perPage = filters.perPage ?? users.per_page ?? 10;
    const page = filters.page ?? users.current_page ?? 1;
    const mappedSortBy = filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : undefined;
    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[mappedSortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortDir: UserSortDirection =
        filters.sortDir === 'asc' || filters.sortDir === 'desc'
            ? filters.sortDir
            : DEFAULT_SORT_DIR;

    const columns = useUserColumns({ page, perPage });
    const additionalColumns = useUserAdditionalColumns();

    const sortStatus: DataTableSortStatus<UserItem> = {
        columnAccessor,
        direction: sortDir,
    };

    return (
        <DataTable<UserItem>
            storeColumnsKey="admin-users-columns-v1"
            records={users.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('user.table.emptyTitle')}
            emptyDescription={t('user.table.emptyDescription')}
            search={{
                value: search,
                label: t('user.table.search'),
                placeholder: t('user.table.placeholderSearch'),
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
            onSortStatusChange={(status) => {
                const accessor = status.sortKey ?? status.columnAccessor;
                if (typeof accessor === 'string') {
                    onSortChange(accessor, status.direction);
                }
            }}
            pagination={{
                page: users.current_page,
                onPageChange,
                totalRecords: users.total,
                recordsPerPage: users.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
