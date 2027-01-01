import {
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/retreat-category/constants';
import {
    useRetreatCategoryAdditionalColumns,
    useRetreatCategoryColumns,
} from '@/features/admin/retreat-category/hooks';
import type {
    PaginatedData,
    RetreatCategory,
    RetreatCategoryFilters,
    RetreatCategorySortDirection,
} from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface RetreatCategoryTableProps {
    categories: PaginatedData<RetreatCategory>;
    filters: RetreatCategoryFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: RetreatCategorySortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: RetreatCategory) => void;
    onDelete: (category: RetreatCategory) => void;
}

export default function RetreatCategoryTable({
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
}: RetreatCategoryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useRetreatCategoryColumns({ rowOffset });
    const additionalColumns = useRetreatCategoryAdditionalColumns({
        onEdit,
        onDelete,
    });

    return (
        <AdminResourceTable<RetreatCategory>
            storeColumnsKey="admin-retreat-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('retreatCategory.noRecordsFound')}
            emptyDescription={t('retreatCategory.emptyDescription')}
            searchLabel={t('retreatCategory.search')}
            searchPlaceholder={t('retreatCategory.placeholderSearch')}
            recordsPerPageLabel={t('retreatCategory.perPage')}
            countLabel={t('retreatCategory.countLabel')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearch}
            onResetFilters={onClearFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
            onEdit={onEdit}
            onDelete={onDelete}
        />
    );
}
