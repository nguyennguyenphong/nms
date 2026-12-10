import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
} from '@/features/admin/retreat/constants';
import {
    useRetreatAdditionalColumns,
    useRetreatColumns,
} from '@/features/admin/retreat/hooks';
import type {
    PaginatedData,
    Retreat,
    RetreatFilters,
    RetreatSortDirection,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface RetreatTableProps {
    retreats: PaginatedData<Retreat>;
    filters: RetreatFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: RetreatSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (retreat: Retreat) => void;
    onDelete: (retreat: Retreat) => void;
}

export default function RetreatTable({
    retreats,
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
    onEdit,
    onDelete,
}: RetreatTableProps) {
    const { t } = useTranslation();
    const rowOffset = (retreats.current_page - 1) * retreats.per_page;
    const columns = useRetreatColumns({ rowOffset });
    const additionalColumns = useRetreatAdditionalColumns({ locale, onEdit, onDelete });
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    const sortStatus: DataTableSortStatus<Retreat> = {
        columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={retreats.data}
            idAccessor="id"
            storeColumnsKey="admin-retreat-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('retreat.emptyTitle')}
            emptyDescription={t('retreat.emptyDescription')}
            search={{
                value: search,
                label: t('retreat.search'),
                placeholder: t('retreat.placeholderSearch'),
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
                page: retreats.current_page,
                onPageChange,
                totalRecords: retreats.total,
                recordsPerPage: retreats.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('retreat.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('retreat.countLabel')}`,
            }}
        />
    );
}
