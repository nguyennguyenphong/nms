import { useMemo } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

type FundTableRecord = DonationFund & {
    urls: {
        show: string | null;
        deleteConfirmation: string | null;
    };
};

interface FundTableProps {
    funds: PaginatedData<DonationFund>;
    filters: DonationFundFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: DonationFundSortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function FundTable({
    funds,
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
}: FundTableProps) {
    const columns = useFundColumns() as DataTableColumn<FundTableRecord>[];
    const additionalColumns =
        useFundAdditionalColumns() as DataTableColumn<FundTableRecord>[];
    const { t } = useTranslation();

    const items = useMemo(
        () => ({
            ...funds,
            data: funds.data.map((fund) => ({
                ...fund,
                urls: {
                    show: fund.detail_url,
                    deleteConfirmation: fund.delete_confirmation_url,
                },
            })),
        }),
        [funds],
    );

    return (
        <AdminResourceTable<FundTableRecord>
            storeColumnsKey="admin-donation-fund-columns-v1"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('donationFund.noRecordsFound')}
            emptyDescription={t('donationFund.emptyDescription')}
            recordsPerPageLabel={t('donationFund.perPage')}
            countLabel={t('donationFund.countLabel')}
            searchLabel={t('donationFund.search')}
            searchPlaceholder={t('donationFund.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
