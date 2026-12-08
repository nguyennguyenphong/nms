import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    useScriptureAdditionalColumns,
    useScriptureColumns,
} from '@/features/admin/temple-scripture/hooks';
import type {
    PaginatedData,
    TempleScripture,
    TempleScriptureFilters,
    TempleScriptureSortBy,
    TempleScriptureSortDirection,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface ScriptureTableProps {
    scriptures: PaginatedData<TempleScripture>;
    filters: TempleScriptureFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: TempleScriptureSortBy, direction: TempleScriptureSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function ScriptureTable({
    scriptures,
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
}: ScriptureTableProps) {
    const columns = useScriptureColumns();
    const additionalColumns = useScriptureAdditionalColumns();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleScripture> = {
        columnAccessor: filters.sortBy,
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={scriptures.data}
            idAccessor="id"
            storeColumnsKey="admin-temple-scripture-columns-v1"
            minWidth={760}
            fetching={fetching}
            emptyTitle={t('templeScripture.noRecordsFound')}
            emptyDescription={t('templeScripture.emptyDescription')}
            search={{
                value: search,
                label: t('templeScripture.search'),
                placeholder: t('templeScripture.placeholderSearch'),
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
                    onSortChange(sortBy as TempleScriptureSortBy, status.direction);
                }
            }}
            pagination={{
                page: scriptures.current_page,
                onPageChange,
                totalRecords: scriptures.total,
                recordsPerPage: scriptures.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t('templeScripture.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeScripture.countLabel')}`,
            }}
        />
    );
}
