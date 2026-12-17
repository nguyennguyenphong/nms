import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    useNewsAdditionalColumns,
    useNewsColumns,
} from '@/features/admin/temple-news/hooks';
import type {
    PaginatedData,
    TempleNews,
    TempleNewsFilters,
    TempleNewsSortDirection,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface NewsTableProps {
    news: PaginatedData<TempleNews>;
    filters: TempleNewsFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: TempleNewsSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (news: TempleNews) => void;
    onDelete: (news: TempleNews) => void;
}

export default function NewsTable({
    news,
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
}: NewsTableProps) {
    const { t } = useTranslation();
    const rowOffset = (news.current_page - 1) * news.per_page;
    const columns = useNewsColumns({ rowOffset });
    const additionalColumns = useNewsAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortAccessorMap: Record<string, string> = {
        updatedAt: 'updated_at',
        createdAt: 'created_at',
        publishedAt: 'published_at',
        priorityLevel: 'priority_level',
        viewCount: 'view_count',
        categoryId: 'category_id',
    };

    const sortStatus: DataTableSortStatus<TempleNews> = {
        columnAccessor: sortAccessorMap[filters.sortBy] ?? filters.sortBy,
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={news.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-news-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeNews.emptyTempleNewsTitle')}
            emptyDescription={t('templeNews.emptyTempleNewsDescription')}
            search={{
                value: search,
                label: t('templeNews.search'),
                placeholder: t('templeNews.placeholderSearch'),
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
                page: news.current_page,
                onPageChange,
                totalRecords: news.total,
                recordsPerPage: news.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t('templeNews.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNews.countLabel')}`,
            }}
        />
    );
}
