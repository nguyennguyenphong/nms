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

    const sortStatus: DataTableSortStatus<TempleEvent> = {
        columnAccessor: filters.sort_by,
        direction: filters.sort_dir,
    };

    return (
        <DataTable
            columns={columns}
            records={events.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-event-columns-v2"
            minWidth={720}
            fetching={fetching}
            emptyTitle="Chưa có sự kiện"
            emptyDescription="Không tìm thấy sự kiện nào phù hợp."
            search={{
                value: search,
                label: 'Tìm kiếm',
                placeholder: 'Tìm theo tên, slug, địa điểm...',
                buttonLabel: 'Tìm kiếm',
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
