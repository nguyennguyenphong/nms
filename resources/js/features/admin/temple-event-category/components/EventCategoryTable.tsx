import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-event-category/constants';
import {
    useEventCategoryAdditionalColumns,
    useEventCategoryColumns,
} from '@/features/admin/temple-event-category/hooks';
import type {
    EventCategory,
    EventCategoryFilters,
    EventCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface EventCategoryTableProps {
    categories: PaginatedData<EventCategory>;
    filters: EventCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: EventCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: EventCategory) => void;
    onDelete: (category: EventCategory) => void;
}

export default function EventCategoryTable({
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
}: EventCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useEventCategoryColumns();
    const additionalColumns = useEventCategoryAdditionalColumns();

    return (
        <AdminResourceTable<EventCategory>
            storeColumnsKey="admin-temple-event-category-columns-v4"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('templeEventCategory.noRecordsFound')}
            emptyDescription={t('templeEventCategory.emptyDescription')}
            recordsPerPageLabel={t('templeEventCategory.perPage')}
            countLabel={t('templeEventCategory.countLabel')}
            onEdit={onEdit}
            onDelete={onDelete}
            searchLabel={t('templeEventCategory.search')}
            searchPlaceholder={t('templeEventCategory.placeholderSearch')}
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
