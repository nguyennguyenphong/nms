import { useMemo } from 'react';
import type { DataTableSortStatus } from 'mantine-datatable';

import createEventColumns, {
    createEventAdditionalColumns,
} from '@/features/admin/temple-event/components/createEventColumns';
import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';
import DataTable from '@/shared/ui/data-display/DataTable';
import { useTranslation } from '@/shared/i18n';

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
    const columns = useMemo(() => createEventColumns(), []);
    const additionalColumns = useMemo(() => createEventAdditionalColumns(), []);
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleEvent> = {
        columnAccessor: filters.sort_by,
        direction: filters.sort_dir,
    };

    return (
        <DataTable
            columns={columns}
            records={events.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-event-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t("table.empty_title")}
            emptyDescription={t("table.empty_description")}
            search={{
                value: search,
                label: t("input.labels.search"),
                placeholder: t("input.placeholder.search"),
                buttonLabel: t("input.placeholder.search"),
                onChange: onSearchChange,
                onSearch,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel="Xóa bộ lọc"
            onClearFilters={onClearFilters}
            columnVisibility={{
                label: 'Cấu hình cột',
                resetLabel: 'Khôi phục mặc định',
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
                recordsPerPageLabel: 'Số dòng mỗi trang',
                paginationText: ({ from, to, totalRecords }) =>
                    `Hiển thị ${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
