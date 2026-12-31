import {
    useNewsAdditionalColumns,
    useNewsColumns,
} from '@/features/admin/temple-news/hooks';
import {
    TEMPLE_NEWS_ACCESSOR_TO_QUERY,
    TEMPLE_NEWS_QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-news/hooks/useTempleNews';
import type {
    PaginatedData,
    TempleNews,
    TempleNewsFilters,
    TempleNewsSortDirection,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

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

    return (
        <AdminResourceTable<TempleNews>
            storeColumnsKey="admin-temple-news-columns-v1"
            items={news}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={TEMPLE_NEWS_QUERY_TO_ACCESSOR}
            accessorToQuery={TEMPLE_NEWS_ACCESSOR_TO_QUERY}
            defaultSortBy="updated_at"
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('templeNews.emptyTempleNewsTitle')}
            emptyDescription={t('templeNews.emptyTempleNewsDescription')}
            searchLabel={t('templeNews.search')}
            searchPlaceholder={t('templeNews.placeholderSearch')}
            recordsPerPageLabel={t('templeNews.perPage')}
            countLabel={t('templeNews.countLabel')}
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
