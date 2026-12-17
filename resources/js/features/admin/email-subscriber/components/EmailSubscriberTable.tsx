import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/email-subscriber/constants';
import {
    useEmailSubscriberAdditionalColumns,
    useEmailSubscriberColumns,
} from '@/features/admin/email-subscriber/hooks';
import type {
    EmailSubscriberFilters,
    EmailSubscriberItem,
    EmailSubscriberSortDirection,
    PaginatedData,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface EmailSubscriberTableProps {
    subscribers: PaginatedData<EmailSubscriberItem>;
    filters: EmailSubscriberFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (accessor: string, direction: EmailSubscriberSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function EmailSubscriberTable({
    subscribers,
    filters,
    locale: _locale,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: EmailSubscriberTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const perPage = filters.perPage ?? subscribers.per_page ?? 10;
    const page = filters.page ?? subscribers.current_page ?? 1;
    const mappedSortBy = filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : undefined;
    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[mappedSortBy ?? DEFAULT_SORT_BY] ?? 'updated_at';
    const sortDir: EmailSubscriberSortDirection =
        filters.sortDir === 'asc' || filters.sortDir === 'desc'
            ? filters.sortDir
            : DEFAULT_SORT_DIR;

    const columns = useEmailSubscriberColumns({ page, perPage });
    const additionalColumns = useEmailSubscriberAdditionalColumns();

    const sortStatus: DataTableSortStatus<EmailSubscriberItem> = {
        columnAccessor,
        direction: sortDir,
    };

    return (
        <DataTable<EmailSubscriberItem>
            storeColumnsKey="admin-email-subscribers-columns-v2"
            records={subscribers.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('emailSubscriber.table.emptyTitle')}
            emptyDescription={t('emailSubscriber.table.emptyDescription')}
            search={{
                value: search,
                label: t('emailSubscriber.table.search'),
                placeholder: t('emailSubscriber.table.placeholderSearch'),
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch: onSearchSubmit,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onResetFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(status) => {
                const accessor = status.sortKey ?? status.columnAccessor;
                if (typeof accessor === 'string') {
                    onSortChange(accessor, status.direction);
                }
            }}
            pagination={{
                page: subscribers.current_page,
                onPageChange,
                totalRecords: subscribers.total,
                recordsPerPage: subscribers.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
