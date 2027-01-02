import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-scripture-category/constants';
import {
    useScriptureCategoryAdditionalColumns,
    useScriptureCategoryColumns,
} from '@/features/admin/temple-scripture-category/hooks';
import type {
    PaginatedData,
    ScriptureCategory,
    ScriptureCategoryFilters,
    ScriptureCategorySortDirection,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface TempleScriptureCategoryTableProps {
    categories: PaginatedData<ScriptureCategory>;
    filters: ScriptureCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: ScriptureCategorySortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: ScriptureCategory) => void;
    onDelete: (category: ScriptureCategory) => void;
}

export default function TempleScriptureCategoryTable({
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
}: TempleScriptureCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useScriptureCategoryColumns();
    const additionalColumns = useScriptureCategoryAdditionalColumns();

    return (
        <AdminResourceTable<ScriptureCategory>
            storeColumnsKey="admin-temple-scripture-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('templeScriptureCategory.noRecordsFound')}
            emptyDescription={t('templeScriptureCategory.emptyDescription')}
            recordsPerPageLabel={t('templeScriptureCategory.perPage')}
            countLabel={t('templeScriptureCategory.countLabel')}
            onEdit={onEdit}
            onDelete={onDelete}
            searchLabel={t('templeScriptureCategory.search')}
            searchPlaceholder={t(
                'templeScriptureCategory.placeholderSearch',
            )}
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
