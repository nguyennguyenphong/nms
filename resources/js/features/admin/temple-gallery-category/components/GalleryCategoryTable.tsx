import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-gallery-category/constants';
import {
    useGalleryCategoryAdditionalColumns,
    useGalleryCategoryColumns,
} from '@/features/admin/temple-gallery-category/hooks';
import type {
    GalleryCategory,
    GalleryCategoryFilters,
    GalleryCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface GalleryCategoryTableProps {
    categories: PaginatedData<GalleryCategory>;
    filters: GalleryCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: GalleryCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: GalleryCategory) => void;
    onDelete: (category: GalleryCategory) => void;
}

export default function GalleryCategoryTable({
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
}: GalleryCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useGalleryCategoryColumns();
    const additionalColumns = useGalleryCategoryAdditionalColumns();

    return (
        <AdminResourceTable<GalleryCategory>
            storeColumnsKey="admin-temple-gallery-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('templeGalleryCategory.noRecordsFound')}
            emptyDescription={t('templeGalleryCategory.emptyDescription')}
            recordsPerPageLabel={t('templeGalleryCategory.perPage')}
            countLabel={t('templeGalleryCategory.countLabel')}
            onEdit={onEdit}
            onDelete={onDelete}
            searchLabel={t('templeGalleryCategory.search')}
            searchPlaceholder={t('templeGalleryCategory.placeholderSearch')}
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
