import { router } from '@inertiajs/react';
import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo, useState } from 'react';

import {
    useAbbotAdditionalColumns,
    useAbbotColumns,
} from '@/features/admin/temple-abbot/hooks';
import type {
    PaginatedData,
    TempleAbbotFilters,
    TempleAbbotItem,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface AbbotTableProps {
    abbots: PaginatedData<TempleAbbotItem>;
    filters: TempleAbbotFilters;
    locale: string;
    indexUrl: string;
}

const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    dharmaName: 'dharma_name',
    dharma_name: 'dharma_name',
    fullName: 'full_name',
    full_name: 'full_name',
    dateOfBirth: 'date_of_birth',
    date_of_birth: 'date_of_birth',
    tenure: 'tenure',
    tenureStartYear: 'tenure_start_year',
    tenure_start_year: 'tenure_start_year',
    isCurrent: 'is_current',
    is_current: 'is_current',
    isPublished: 'is_published',
    is_published: 'is_published',
    displayOrder: 'display_order',
    display_order: 'display_order',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    dharma_name: 'dharmaName',
    full_name: 'fullName',
    date_of_birth: 'dateOfBirth',
    tenure: 'tenure',
    tenure_start_year: 'tenureStartYear',
    is_current: 'isCurrent',
    is_published: 'isPublished',
    display_order: 'displayOrder',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export default function AbbotTable({
    abbots,
    filters,
    locale,
    indexUrl,
}: AbbotTableProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    const perPage = filters.perPage ?? abbots.per_page ?? 10;
    const page = filters.page ?? abbots.current_page ?? 1;
    const [searchInput, setSearchInput] = useState(filters.search ?? '');
    const rawSortBy = filters.sortBy ?? 'updatedAt';
    const sortBy = QUERY_TO_SORT_ACCESSOR[rawSortBy] ?? 'updated_at';
    const sortDir = filters.sortDir === 'asc' ? 'asc' : 'desc';

    const columns = useAbbotColumns({ page, perPage });
    const additionalColumns = useAbbotAdditionalColumns();

    const visitWithFilters = (next: Partial<TempleAbbotFilters>) => {
        const mergedSearch = next.search !== undefined ? next.search : (filters.search ?? '');
        const mergedSortBy = next.sortBy ?? SORT_ACCESSOR_TO_QUERY[sortBy] ?? 'updatedAt';
        const mergedSortDir = next.sortDir ?? sortDir;
        const mergedPerPage = next.perPage ?? perPage;
        const mergedPage = next.page ?? 1;

        router.get(
            indexUrl,
            {
                ...(mergedSearch ? { search: mergedSearch } : {}),
                sortBy: mergedSortBy,
                sortDir: mergedSortDir,
                perPage: mergedPerPage,
                page: mergedPage,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const sortStatus: DataTableSortStatus<TempleAbbotItem> = {
        columnAccessor: sortBy,
        direction: sortDir,
    };

    return (
        <DataTable<TempleAbbotItem>
            storeColumnsKey="admin-temple-abbots-columns-v1"
            records={abbots.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            emptyTitle={t('templeAbbot.table.emptyTitle')}
            emptyDescription={t('templeAbbot.table.emptyDescription')}
            search={{
                value: searchInput,
                label: t('templeAbbot.table.search'),
                placeholder: t('templeAbbot.table.placeholderSearch'),
                buttonLabel: t('actions.search'),
                onChange: setSearchInput,
                onSearch: () => visitWithFilters({ search: searchInput.trim(), page: 1 }),
            }}
            hasActiveFilters={Boolean(filters.search)}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={() => {
                setSearchInput('');
                visitWithFilters({ search: '', page: 1 });
            }}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(status) => {
                const accessor = status.sortKey ?? status.columnAccessor;
                if (typeof accessor === 'string') {
                    visitWithFilters({
                        sortBy: SORT_ACCESSOR_TO_QUERY[accessor] ?? 'updatedAt',
                        sortDir: status.direction,
                        page: 1,
                    });
                }
            }}
            pagination={{
                page: abbots.current_page,
                onPageChange: (nextPage) => visitWithFilters({ page: nextPage }),
                totalRecords: abbots.total,
                recordsPerPage: abbots.per_page,
                onRecordsPerPageChange: (nextPerPage) =>
                    visitWithFilters({ perPage: nextPerPage, page: 1 }),
                recordsPerPageOptions: [10, 25, 50, 100],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
