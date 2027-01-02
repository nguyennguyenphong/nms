import { router } from '@inertiajs/react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/charity-activity/constants';
import {
    useCharityActivityAdditionalColumns,
    useCharityActivityColumns,
} from '@/features/admin/charity-activity/hooks';
import type {
    CharityActivity,
    CharityActivityFilters,
    CharityActivitySortDirection,
    PaginatedData,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface CharityActivityTableProps {
    activities: PaginatedData<CharityActivity>;
    filters: CharityActivityFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: CharityActivitySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function CharityActivityTable({
    activities,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
}: CharityActivityTableProps) {
    const columns = useCharityActivityColumns();
    const additionalColumns = useCharityActivityAdditionalColumns();
    const { t } = useTranslation();

    return (
        <AdminResourceTable<CharityActivity>
            storeColumnsKey="admin-charity-activity-columns-v2"
            items={activities}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('charityActivity.emptyTitle')}
            emptyDescription={t('charityActivity.emptyDescription')}
            recordsPerPageLabel={t('charityActivity.perPage')}
            countLabel={t('charityActivity.countLabel')}
            searchLabel={t('charityActivity.search')}
            searchPlaceholder={t('charityActivity.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onEdit={(activity) => router.visit(activity.detail_url)}
            onDelete={(activity) => router.visit(activity.delete_confirmation_url)}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
