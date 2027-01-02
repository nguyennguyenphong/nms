import {
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-event/constants';
import {
    useEventAdditionalColumns,
    useEventColumns,
} from '@/features/admin/temple-event/hooks';
import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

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
    const { t } = useTranslation();

    return (
        <AdminResourceTable<TempleEvent>
            storeColumnsKey="admin-temple-event-columns-v9"
            items={events}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('templeEvent.emptyTempleEventTitle')}
            emptyDescription={t('templeEvent.emptyTempleEventDescription')}
            searchLabel={t('templeEvent.search')}
            searchPlaceholder={t('templeEvent.placeholderSearch')}
            recordsPerPageLabel={t('templeEvent.perPage')}
            countLabel={t('templeEvent.countLabel')}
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
