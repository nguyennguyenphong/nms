import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface DonationTableProps {
    donations: PaginatedData<Donation>;
    filters: DonationFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: DonationSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function DonationTable({
    donations,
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
}: DonationTableProps) {
    const { t } = useTranslation();
    const rowOffset = (donations.current_page - 1) * donations.per_page;
    const columns = useDonationColumns(rowOffset);
    const additionalColumns = useDonationAdditionalColumns(locale);
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    const sortStatus: DataTableSortStatus<Donation> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={donations.data}
            idAccessor="id"
            storeColumnsKey="admin-donation-columns-v4"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('donation.noRecordsFound')}
            emptyDescription={t('donation.emptyDescription')}
            search={{
                value: search,
                label: t('donation.search'),
                placeholder: t('donation.placeholderSearch'),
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
                page: donations.current_page,
                onPageChange,
                totalRecords: donations.total,
                recordsPerPage: donations.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('donation.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('donation.countLabel')}`,
            }}
        />
    );
}
