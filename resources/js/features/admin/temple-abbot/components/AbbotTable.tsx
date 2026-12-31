import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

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
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function AbbotTable({
    abbots,
    filters,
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
    const rowOffset = (abbots.current_page - 1) * abbots.per_page;
    const columns = useAbbotColumns({ rowOffset });
    const additionalColumns = useAbbotAdditionalColumns();

    return (
        <AdminResourceTable<TempleAbbotItem>
            storeColumnsKey="admin-temple-abbots-columns-v2"
            items={abbots}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('templeAbbot.table.emptyTitle')}
            emptyDescription={t('templeAbbot.table.emptyDescription')}
            searchLabel={t('templeAbbot.table.search')}
            searchPlaceholder={t('templeAbbot.table.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
