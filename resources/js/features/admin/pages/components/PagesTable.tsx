import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/pages/constants';
import {
    usePagesAdditionalColumns,
    usePagesColumns,
} from '@/features/admin/pages/hooks';
import type {
    PageFilters,
    PageItem,
    PaginatedData,
    SortDirection,
} from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface PagesTableProps {
    pages: PaginatedData<PageItem>;
    filters: PageFilters;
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
    const columns = usePagesColumns();
    const additionalColumns = usePagesAdditionalColumns();

    return (
        <AdminResourceTable<PageItem>
            storeColumnsKey="admin-pages-columns-v1"
            items={pages}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={820}
            emptyTitle={t('pages.table.emptyTitle')}
            emptyDescription={t('pages.table.emptyDescription')}
            searchLabel={t('pages.table.search')}
            searchPlaceholder={t('pages.table.placeholderSearch')}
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
