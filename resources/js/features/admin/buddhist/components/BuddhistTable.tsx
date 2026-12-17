import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/buddhist/constants';
import {
    useBuddhistAdditionalColumns,
    useBuddhistColumns,
} from '@/features/admin/buddhist/hooks';
import type {
    BuddhistFilters,
    BuddhistItem,
    BuddhistSortDirection,
    PaginatedData,
} from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface BuddhistTableProps {
    buddhists: PaginatedData<BuddhistItem>;
    filters: BuddhistFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (accessor: string, direction: BuddhistSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function BuddhistTable({
    buddhists,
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
}: BuddhistTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const perPage = filters.perPage ?? buddhists.per_page ?? 10;
    const page = filters.page ?? buddhists.current_page ?? 1;
    const mappedSortBy = filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : undefined;
    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[mappedSortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortDir: BuddhistSortDirection =
        filters.sortDir === 'asc' || filters.sortDir === 'desc'
            ? filters.sortDir
            : DEFAULT_SORT_DIR;

    const columns = useBuddhistColumns({ page, perPage });
    const additionalColumns = useBuddhistAdditionalColumns();

    const sortStatus: DataTableSortStatus<BuddhistItem> = {
        columnAccessor,
        direction: sortDir,
    };

    return (
        <DataTable<BuddhistItem>
            storeColumnsKey="admin-buddhists-columns-v1"
            records={buddhists.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('buddhist.table.emptyTitle')}
            emptyDescription={t('buddhist.table.emptyDescription')}
            search={{
                value: search,
                label: t('buddhist.table.search'),
                placeholder: t('buddhist.table.placeholderSearch'),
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
                page: buddhists.current_page,
                onPageChange,
                totalRecords: buddhists.total,
                recordsPerPage: buddhists.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
