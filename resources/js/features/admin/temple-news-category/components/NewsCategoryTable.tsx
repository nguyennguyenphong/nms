import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface NewsCategoryTableProps {
    categories: PaginatedData<NewsCategory>;
    filters: NewsCategoryFilters;
    locale: string;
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
}: NewsCategoryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useNewsCategoryColumns({ rowOffset });
    const additionalColumns = useNewsCategoryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<NewsCategory> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-news-category-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeNewsCategory.noRecordsFound')}
            emptyDescription={t('templeNewsCategory.emptyDescription')}
            search={{
                value: search,
                label: t('templeNewsCategory.search'),
                placeholder: t('templeNewsCategory.placeholderSearch'),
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
                recordsPerPageLabel: t('templeNewsCategory.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNewsCategory.countLabel')}`,
            }}
        />
    );
}
