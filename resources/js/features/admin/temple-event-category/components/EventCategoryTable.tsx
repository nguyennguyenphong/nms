import { useMemo } from 'react';
import type { DataTableSortStatus } from 'mantine-datatable';

import createEventCategoryColumns, {
    createEventCategoryAdditionalColumns,
} from '@/features/admin/temple-event-category/components/createEventCategoryColumns';
import type {
    EventCategory,
    EventCategoryFilters,
    EventCategorySortDirection,
    PaginatedData,
} from '@/features/admin/temple-event-category/types';
import DataTable from '@/shared/ui/data-display/DataTable';
import { useTranslation } from "@/shared/i18n";

interface EventCategoryTableProps {
    categories: PaginatedData<EventCategory>;
    filters: EventCategoryFilters;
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
    const { t } = useTranslation();
    const columns = useMemo(() => createEventCategoryColumns(), []);
    const additionalColumns = useMemo(
        () => createEventCategoryAdditionalColumns(), []
    );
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
            storeColumnsKey="admin-temple-event-category-columns-v4"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t("templeEventCategory.noRecordsFound")}
            emptyDescription={t("templeEventCategory.emptyDescription")}
            search={{
                value: search,
                label: t("templeEventCategory.search"),
                placeholder: t("templeEventCategory.placeholderSearch"),
                buttonLabel: t("actions.search"),
                onChange: onSearchChange,
                onSearch,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t("actions.resetFilters")}
            onClearFilters={onClearFilters}
            columnVisibility={{
                label: t("actions.columnVisibility"),
                resetLabel: t("actions.resetColumns"),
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
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t("templeEventCategory.perPage"),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeEventCategory.countLabel")}`,
            }}
        />
    );
}
