import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    useLogAdditionalColumns,
    useLogColumns,
} from '@/features/admin/temple-notification-log/hooks';
import type {
    LogColumnAccessor,
    LogFilters,
    LogSortBy,
    LogSortDirection,
    PaginatedData,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

const QUERY_TO_SORT_ACCESSOR: Record<LogSortBy, LogColumnAccessor> = {
    id: 'id',
    channel: 'channel',
    status: 'status',
    sentAt: 'sent_at',
    deliveredAt: 'delivered_at',
    openedAt: 'opened_at',
    clickedAt: 'clicked_at',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, LogSortBy> = {
    id: 'id',
    channel: 'channel',
    status: 'status',
    sent_at: 'sentAt',
    delivered_at: 'deliveredAt',
    opened_at: 'openedAt',
    clicked_at: 'clickedAt',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

interface LogTableProps {
    logs: PaginatedData<TempleNotificationLog>;
    filters: LogFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: LogSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onView: (log: TempleNotificationLog) => void;
    onDelete: (log: TempleNotificationLog) => void;
}

export default function LogTable({
    logs,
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
    onView,
    onDelete,
}: LogTableProps) {
    const rowOffset = (logs.current_page - 1) * logs.per_page;
    const columns = useLogColumns({ rowOffset });
    const additionalColumns = useLogAdditionalColumns({ onView, onDelete });
    const { numberFormat } = useSystemFormat();
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleNotificationLog> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={logs.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-notification-log-columns-v1"
            minWidth={780}
            fetching={fetching}
            emptyTitle={t('templeNotificationLog.noRecordsFound')}
            emptyDescription={t('templeNotificationLog.emptyDescription')}
            search={{
                value: search,
                label: t('templeNotificationLog.search'),
                placeholder: t('templeNotificationLog.placeholderSearch'),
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
            onSortStatusChange={(nextSort) => {
                const rawSortBy = nextSort.sortKey ?? nextSort.columnAccessor;
                if (typeof rawSortBy === 'string') {
                    onSortChange(
                        SORT_ACCESSOR_TO_QUERY[rawSortBy] ?? rawSortBy,
                        nextSort.direction,
                    );
                }
            }}
            pagination={{
                page: logs.current_page,
                onPageChange,
                totalRecords: logs.total,
                recordsPerPage: logs.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t('templeNotificationLog.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNotificationLog.countLabel')}`,
            }}
        />
    );
}
