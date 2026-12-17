import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface GalleryCategoryTableProps {
    categories: PaginatedData<GalleryCategory>;
    filters: GalleryCategoryFilters;
    locale: string;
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
    locale: _locale,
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
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useGalleryCategoryColumns({ rowOffset });
    const additionalColumns = useGalleryCategoryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<GalleryCategory> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-gallery-category-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeGalleryCategory.noRecordsFound')}
            emptyDescription={t('templeGalleryCategory.emptyDescription')}
            search={{
                value: search,
                label: t('templeGalleryCategory.search'),
                placeholder: t('templeGalleryCategory.placeholderSearch'),
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onClearFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(status) => {
                const sortBy = status.sortKey ?? status.columnAccessor;

                if (typeof sortBy === 'string') {
                    onSortChange(sortBy, status.direction);
                }
            }}
            pagination={{
                page: categories.current_page,
                onPageChange,
                totalRecords: categories.total,
                recordsPerPage: categories.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('templeGalleryCategory.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeGalleryCategory.countLabel')}`,
            }}
        />
    );
}
