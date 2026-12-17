import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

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
    onSortChange: (sortBy: string, direction: TempleGallerySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (gallery: TempleGallery) => void;
    onDelete: (gallery: TempleGallery) => void;
}

export default function GalleryTable({
    galleries,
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
}: GalleryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (galleries.current_page - 1) * galleries.per_page;
    const columns = useGalleryColumns({ rowOffset });
    const additionalColumns = useGalleryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<TempleGallery> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={galleries.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-gallery-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeGallery.noRecordsFound')}
            emptyDescription={t('templeGallery.emptyDescription')}
            search={{
                value: search,
                label: t('templeGallery.search'),
                placeholder: t('templeGallery.placeholderSearch'),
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
                page: galleries.current_page,
                onPageChange,
                totalRecords: galleries.total,
                recordsPerPage: galleries.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('templeGallery.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeGallery.countLabel')}`,
            }}
        />
    );
}
