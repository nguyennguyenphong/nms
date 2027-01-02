import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-notification-category/constants';
import {
    useNotificationCategoryAdditionalColumns,
    useNotificationCategoryColumns,
} from '@/features/admin/temple-notification-category/hooks';
import type {
    NotificationCategory,
    NotificationCategoryFilters,
    NotificationCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface NotificationCategoryTableProps {
    categories: PaginatedData<NotificationCategory>;
    filters: NotificationCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: NotificationCategorySortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: NotificationCategory) => void;
    onDelete: (category: NotificationCategory) => void;
}

export default function NotificationCategoryTable({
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
}: NotificationCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useNotificationCategoryColumns();
    const additionalColumns = useNotificationCategoryAdditionalColumns();

    return (
        <AdminResourceTable<NotificationCategory>
            storeColumnsKey="admin-temple-notification-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('templeNotificationCategory.noRecordsFound')}
            emptyDescription={t('templeNotificationCategory.emptyDescription')}
            recordsPerPageLabel={t('templeNotificationCategory.perPage')}
            countLabel={t('templeNotificationCategory.countLabel')}
            onEdit={onEdit}
            onDelete={onDelete}
            searchLabel={t('templeNotificationCategory.search')}
            searchPlaceholder={t(
                'templeNotificationCategory.placeholderSearch',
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
