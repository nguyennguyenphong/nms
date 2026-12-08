import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
} from '@/features/admin/donation-fund/constants';
import {
    useFundAdditionalColumns,
    useFundColumns,
} from '@/features/admin/donation-fund/hooks';
import type {
    DonationFund,
    DonationFundFilters,
    DonationFundSortDirection,
    PaginatedData,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface FundTableProps {
    funds: PaginatedData<DonationFund>;
    filters: DonationFundFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: DonationFundSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function FundTable({
    funds,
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
}: FundTableProps) {
    const columns = useFundColumns();
    const additionalColumns = useFundAdditionalColumns(locale);
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<DonationFund> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={funds.data}
            idAccessor="id"
            storeColumnsKey="admin-donation-fund-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('donationFund.noRecordsFound')}
            emptyDescription={t('donationFund.emptyDescription')}
            search={{
                value: search,
                label: t('donationFund.search'),
                placeholder: t('donationFund.placeholderSearch'),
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
                page: funds.current_page,
                onPageChange,
                totalRecords: funds.total,
                recordsPerPage: funds.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('donationFund.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('donationFund.countLabel')}`,
            }}
        />
    );
}
