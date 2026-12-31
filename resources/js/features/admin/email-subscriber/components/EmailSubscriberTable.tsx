import { router } from '@inertiajs/react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface EmailSubscriberTableProps {
    subscribers: PaginatedData<EmailSubscriberItem>;
    filters: EmailSubscriberFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: EmailSubscriberSortDirection,
    ) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function EmailSubscriberTable({
    subscribers,
    filters,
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
    const columns = useEmailSubscriberColumns();
    const additionalColumns = useEmailSubscriberAdditionalColumns();

    return (
        <AdminResourceTable<EmailSubscriberItem>
            storeColumnsKey="admin-email-subscribers-columns-v2"
            items={subscribers}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('emailSubscriber.table.emptyTitle')}
            emptyDescription={t('emailSubscriber.table.emptyDescription')}
            searchLabel={t('emailSubscriber.table.search')}
            searchPlaceholder={t('emailSubscriber.table.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onEdit={(row) => router.visit(row.detail_url)}
            onDelete={(row) => router.visit(row.delete_confirmation_url)}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
