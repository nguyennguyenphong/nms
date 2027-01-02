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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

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
    const { t } = useTranslation();

    return (
        <AdminResourceTable<TempleNotificationLog>
            storeColumnsKey="admin-temple-notification-log-columns-v1"
            items={logs}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={780}
            hideIndexColumn
            emptyTitle={t('templeNotificationLog.noRecordsFound')}
            emptyDescription={t('templeNotificationLog.emptyDescription')}
            searchLabel={t('templeNotificationLog.search')}
            searchPlaceholder={t('templeNotificationLog.placeholderSearch')}
            recordsPerPageLabel={t('templeNotificationLog.perPage')}
            countLabel={t('templeNotificationLog.countLabel')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearch}
            onResetFilters={onClearFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
            onEdit={onView}
            onDelete={onDelete}
        />
    );
}
