import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface NotificationCategoryTableProps {
    categories: PaginatedData<NotificationCategory>;
    filters: NotificationCategoryFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: NotificationCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: NotificationCategory) => void;
    onDelete: (category: NotificationCategory) => void;
}

export default function NotificationCategoryTable({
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
}: NotificationCategoryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useNotificationCategoryColumns({ rowOffset });
    const additionalColumns = useNotificationCategoryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<NotificationCategory> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-notification-category-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('templeNotificationCategory.noRecordsFound')}
            emptyDescription={t('templeNotificationCategory.emptyDescription')}
            search={{
                value: search,
                label: t('templeNotificationCategory.search'),
                placeholder: t('templeNotificationCategory.placeholderSearch'),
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
                recordsPerPageLabel: t('templeNotificationCategory.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNotificationCategory.countLabel')}`,
            }}
        />
    );
}
