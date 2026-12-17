import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import { QUERY_TO_SORT_ACCESSOR } from '@/features/admin/charity-activity/constants';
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface CharityActivityTableProps {
    activities: PaginatedData<CharityActivity>;
    filters: CharityActivityFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: CharityActivitySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function CharityActivityTable({
    activities,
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
}: CharityActivityTableProps) {
    const rowOffset = (activities.current_page - 1) * activities.per_page;
    const columns = useCharityActivityColumns(rowOffset);
    const additionalColumns = useCharityActivityAdditionalColumns();
    const { numberFormat } = useSystemFormat();
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<CharityActivity> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={activities.data}
            idAccessor="id"
            storeColumnsKey="admin-charity-activity-columns-v2"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('charityActivity.emptyTitle')}
            emptyDescription={t('charityActivity.emptyDescription')}
            search={{
                value: search,
                label: t('charityActivity.search'),
                placeholder: t('charityActivity.placeholderSearch'),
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
            onSortStatusChange={(status) => {
                const sortBy = status.sortKey ?? status.columnAccessor;
                if (typeof sortBy === 'string') {
                    onSortChange(sortBy, status.direction);
                }
            }}
            pagination={{
                page: activities.current_page,
                onPageChange,
                totalRecords: activities.total,
                recordsPerPage: activities.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t('charityActivity.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('charityActivity.countLabel')}`,
            }}
        />
    );
}
