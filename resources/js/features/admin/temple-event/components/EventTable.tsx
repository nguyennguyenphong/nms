import { useMemo } from 'react';
import type { DataTableSortStatus } from 'mantine-datatable';

import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';
import DataTable from '@/shared/ui/data-display/DataTable';
import { useTranslation } from '@/shared/i18n';
import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
} from '@/features/admin/temple-event/constants';
import { useEventColumns, useEventAdditionalColumns } from '@/features/admin/temple-event/hooks';

interface EventTableProps {
    events: PaginatedData<TempleEvent>;
    filters: TempleEventFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: TempleEventSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function EventTable({
    events,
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
}: EventTableProps) {
    const columns = useEventColumns();
    const additionalColumns = useEventAdditionalColumns();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleEvent> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={events.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-event-columns-v9"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t("templeEvent.emptyTempleEventTitle")}
            emptyDescription={t("templeEvent.emptyTempleEventDescription")}
            search={{
                value: search,
                label: t("templeEvent.search"),
                placeholder: t("templeEvent.placeholderSearch"),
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
                page: events.current_page,
                onPageChange,
                totalRecords: events.total,
                recordsPerPage: events.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t("templeEvent.perPage"),
                paginationText: ({ from, to, totalRecords }) =>
                    `Hiển thị ${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeEvent.countLabel")}`,
            }}
        />
    );
}
