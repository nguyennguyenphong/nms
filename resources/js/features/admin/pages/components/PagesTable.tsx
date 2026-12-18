import type { DataTableSortStatus } from 'mantine-datatable';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/pages/constants';
import {
    usePagesAdditionalColumns,
    usePagesColumns,
} from '@/features/admin/pages/hooks';
import type {
    PaginatedData,
    PageFilters,
    PageItem,
    SortDirection,
} from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

interface PagesTableProps {
    pages: PaginatedData<PageItem>;
    filters: PageFilters;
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

export default function PagesTable({
    pages,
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
}: PagesTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? pages.per_page ?? 10;
    const page = filters.page ?? pages.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ??
        'updated_at';
    const sortStatus: DataTableSortStatus<PageItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = usePagesColumns({ page, perPage });
    const additionalColumns = usePagesAdditionalColumns();

    return (
        <DataTable<PageItem>
            storeColumnsKey="admin-pages-columns-v1"
            records={pages.data}
            columns={columns}
            idAccessor="id"
            minWidth={820}
            fetching={fetching}
            emptyTitle={t('pages.table.emptyTitle')}
            emptyDescription={t('pages.table.emptyDescription')}
            search={{
                value: search,
                label: t('pages.table.search'),
                placeholder: t('pages.table.placeholderSearch'),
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
                page: pages.current_page,
                onPageChange,
                totalRecords: pages.total,
                recordsPerPage: pages.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
