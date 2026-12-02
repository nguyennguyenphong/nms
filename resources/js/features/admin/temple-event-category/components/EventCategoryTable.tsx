import { useMemo } from 'react';
import type { DataTableSortStatus } from 'mantine-datatable';

import createEventCategoryColumns from '@/features/admin/temple-event-category/components/createEventCategoryColumns';
import type {
    EventCategory,
    EventCategoryFilters,
    EventCategoryLabels,
    EventCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-event-category/types';
import DataTable from '@/shared/ui/data-display/DataTable';

interface EventCategoryTableProps {
    categories: PaginatedData<EventCategory>;
    filters: EventCategoryFilters;
    labels: EventCategoryLabels;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: EventCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function EventCategoryTable({
    categories,
    filters,
    labels,
    locale,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onClearFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
}: EventCategoryTableProps) {
    const columns = useMemo(() => createEventCategoryColumns(labels), [labels]);
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const sortStatus: DataTableSortStatus<EventCategory> = {
        columnAccessor: filters.sort_by,
        direction: filters.sort_dir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-event-category-columns-v2"
            minWidth={720}
            fetching={fetching}
            emptyTitle={labels.empty_title}
            emptyDescription={labels.empty_description}
            search={{
                value: search,
                label: labels.search,
                placeholder: labels.search_placeholder,
                buttonLabel: labels.search,
                onChange: onSearchChange,
                onSearch,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={labels.reset}
            onClearFilters={onClearFilters}
            columnVisibility={{
                label: labels.column_visibility,
                resetLabel: labels.reset_columns,
                labels: {
                    slug: labels.slug,
                    display_order: labels.display_order,
                    is_active: labels.status,
                    updated_at: labels.updated_at,
                    created_at: labels.created_at,
                },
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
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: labels.per_page,
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${labels.count_label}`,
            }}
        />
    );
}
