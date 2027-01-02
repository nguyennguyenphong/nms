import { useMemo } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/donation/constants';
import {
    useDonationAdditionalColumns,
    useDonationColumns,
} from '@/features/admin/donation/hooks';
import type {
    Donation,
    DonationFilters,
    DonationSortDirection,
    PaginatedData,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

type DonationTableRecord = Donation & {
    urls: {
        show: string | null;
        deleteConfirmation: string | null;
    };
};

interface DonationTableProps {
    donations: PaginatedData<Donation>;
    filters: DonationFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: DonationSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function DonationTable({
    donations,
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
}: DonationTableProps) {
    const { t } = useTranslation();
    const columns = useDonationColumns() as DataTableColumn<DonationTableRecord>[];
    const additionalColumns =
        useDonationAdditionalColumns() as DataTableColumn<DonationTableRecord>[];

    const items = useMemo(
        () => ({
            ...donations,
            data: donations.data.map((record) => ({
                ...record,
                urls: {
                    show: record.detail_url,
                    deleteConfirmation: record.delete_confirmation_url,
                },
            })),
        }),
        [donations],
    );

    return (
        <AdminResourceTable<DonationTableRecord>
            storeColumnsKey="admin-donation-columns-v4"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('donation.noRecordsFound')}
            emptyDescription={t('donation.emptyDescription')}
            recordsPerPageLabel={t('donation.perPage')}
            countLabel={t('donation.countLabel')}
            searchLabel={t('donation.search')}
            searchPlaceholder={t('donation.placeholderSearch')}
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
