import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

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
    onSortChange: (sortBy: string, direction: RetreatCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: RetreatCategory) => void;
    onDelete: (category: RetreatCategory) => void;
}

export default function RetreatCategoryTable({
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
}: RetreatCategoryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useRetreatCategoryColumns({ rowOffset });
    const additionalColumns = useRetreatCategoryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<RetreatCategory> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-retreat-category-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('retreatCategory.noRecordsFound')}
            emptyDescription={t('retreatCategory.emptyDescription')}
            search={{
                value: search,
                label: t('retreatCategory.search'),
                placeholder: t('retreatCategory.placeholderSearch'),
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
                recordsPerPageLabel: t('retreatCategory.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('retreatCategory.countLabel')}`,
            }}
        />
    );
}
