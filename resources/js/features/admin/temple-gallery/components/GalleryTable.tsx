import {
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-gallery/constants';
import {
    useGalleryAdditionalColumns,
    useGalleryColumns,
} from '@/features/admin/temple-gallery/hooks';
import type {
    PaginatedData,
    TempleGallery,
    TempleGalleryFilters,
    TempleGallerySortDirection,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface GalleryTableProps {
    galleries: PaginatedData<TempleGallery>;
    filters: TempleGalleryFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: TempleGallerySortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (gallery: TempleGallery) => void;
    onDelete: (gallery: TempleGallery) => void;
}

export default function GalleryTable({
    galleries,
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
}: GalleryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (galleries.current_page - 1) * galleries.per_page;
    const columns = useGalleryColumns({ rowOffset });
    const additionalColumns = useGalleryAdditionalColumns({ onEdit, onDelete });

    return (
        <AdminResourceTable<TempleGallery>
            storeColumnsKey="admin-temple-gallery-columns-v1"
            items={galleries}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('templeGallery.noRecordsFound')}
            emptyDescription={t('templeGallery.emptyDescription')}
            searchLabel={t('templeGallery.search')}
            searchPlaceholder={t('templeGallery.placeholderSearch')}
            recordsPerPageLabel={t('templeGallery.perPage')}
            countLabel={t('templeGallery.countLabel')}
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
