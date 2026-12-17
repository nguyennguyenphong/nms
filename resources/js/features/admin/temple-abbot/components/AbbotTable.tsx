import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-abbot/constants';
import {
    useAbbotAdditionalColumns,
    useAbbotColumns,
} from '@/features/admin/temple-abbot/hooks';
import type {
    PaginatedData,
    TempleAbbotFilters,
    TempleAbbotItem,
    TempleAbbotSortDirection,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface AbbotTableProps {
    abbots: PaginatedData<TempleAbbotItem>;
    filters: TempleAbbotFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (accessor: string, direction: TempleAbbotSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function AbbotTable({
    abbots,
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
}: AbbotTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const perPage = filters.perPage ?? abbots.per_page ?? 10;
    const page = filters.page ?? abbots.current_page ?? 1;
    const mappedSortBy = filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : undefined;
    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[mappedSortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortDir: TempleAbbotSortDirection =
        filters.sortDir === 'asc' || filters.sortDir === 'desc'
            ? filters.sortDir
            : DEFAULT_SORT_DIR;

    const columns = useAbbotColumns({ page, perPage });
    const additionalColumns = useAbbotAdditionalColumns();

    const sortStatus: DataTableSortStatus<TempleAbbotItem> = {
        columnAccessor,
        direction: sortDir,
    };

    return (
        <DataTable<TempleAbbotItem>
            storeColumnsKey="admin-temple-abbots-columns-v2"
            records={abbots.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeAbbot.table.emptyTitle')}
            emptyDescription={t('templeAbbot.table.emptyDescription')}
            search={{
                value: search,
                label: t('templeAbbot.table.search'),
                placeholder: t('templeAbbot.table.placeholderSearch'),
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
                page: abbots.current_page,
                onPageChange,
                totalRecords: abbots.total,
                recordsPerPage: abbots.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
