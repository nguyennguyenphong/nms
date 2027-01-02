import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-news-category/constants';
import {
    useNewsCategoryAdditionalColumns,
    useNewsCategoryColumns,
} from '@/features/admin/temple-news-category/hooks';
import type {
    NewsCategory,
    NewsCategoryFilters,
    NewsCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface NewsCategoryTableProps {
    categories: PaginatedData<NewsCategory>;
    filters: NewsCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: NewsCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: NewsCategory) => void;
    onDelete: (category: NewsCategory) => void;
}

export default function NewsCategoryTable({
    categories,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onClearFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
    onEdit,
    onDelete,
}: NewsCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useNewsCategoryColumns();
    const additionalColumns = useNewsCategoryAdditionalColumns();

    return (
        <AdminResourceTable<NewsCategory>
            storeColumnsKey="admin-temple-news-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('templeNewsCategory.noRecordsFound')}
            emptyDescription={t('templeNewsCategory.emptyDescription')}
            recordsPerPageLabel={t('templeNewsCategory.perPage')}
            countLabel={t('templeNewsCategory.countLabel')}
            onEdit={onEdit}
            onDelete={onDelete}
            searchLabel={t('templeNewsCategory.search')}
            searchPlaceholder={t('templeNewsCategory.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearch}
            onResetFilters={onClearFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
