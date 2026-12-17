import { router } from '@inertiajs/react';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import type { DataTableSortStatus } from 'mantine-datatable';
import { useState } from 'react';

import {
    useMonasticAdditionalColumns,
    useMonasticColumns,
} from '@/features/admin/monastic/hooks';
import type {
    MonasticFilters,
    MonasticItem,
    PaginatedData,
} from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';

interface MonasticTableProps {
    monastics: PaginatedData<MonasticItem>;
    filters: MonasticFilters;
    locale: string;
    indexUrl: string;
}

const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    dharmaName: 'dharma_name',
    dharma_name: 'dharma_name',
    fullName: 'full_name',
    full_name: 'full_name',
    gender: 'gender',
    rankTitle: 'rank_title',
    rank_title: 'rank_title',
    roleAtTemple: 'role_at_temple',
    role_at_temple: 'role_at_temple',
    displayOrder: 'display_order',
    display_order: 'display_order',
    isCurrent: 'is_current',
    is_current: 'is_current',
    isPublished: 'is_published',
    is_published: 'is_published',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    dharma_name: 'dharmaName',
    full_name: 'fullName',
    gender: 'gender',
    rank_title: 'rankTitle',
    role_at_temple: 'roleAtTemple',
    display_order: 'displayOrder',
    is_current: 'isCurrent',
    is_published: 'isPublished',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export default function MonasticTable({
    monastics,
    filters,
    locale: _locale,
    indexUrl,
}: MonasticTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const perPage = filters.perPage ?? monastics.per_page ?? 10;
    const page = filters.page ?? monastics.current_page ?? 1;
    const [searchInput, setSearchInput] = useState(filters.search ?? '');
    const rawSortBy = filters.sortBy ?? 'updatedAt';
    const sortBy = QUERY_TO_SORT_ACCESSOR[rawSortBy] ?? 'updated_at';
    const sortDir = filters.sortDir === 'asc' ? 'asc' : 'desc';

    const columns = useMonasticColumns({ page, perPage });
    const additionalColumns = useMonasticAdditionalColumns();

    const visitWithFilters = (next: Partial<MonasticFilters>) => {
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

    const sortStatus: DataTableSortStatus<MonasticItem> = {
        columnAccessor: sortBy,
        direction: sortDir,
    };

    return (
        <DataTable<MonasticItem>
            storeColumnsKey="admin-monastics-columns-v7"
            records={monastics.data}
            columns={columns}
            idAccessor="id"
            minWidth={720}
            emptyTitle={t('monastic.table.emptyTitle')}
            emptyDescription={t('monastic.table.emptyDescription')}
            search={{
                value: searchInput,
                label: t('monastic.table.search'),
                placeholder: t('monastic.table.placeholderSearch'),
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
                page: monastics.current_page,
                onPageChange: (nextPage) => visitWithFilters({ page: nextPage }),
                totalRecords: monastics.total,
                recordsPerPage: monastics.per_page,
                onRecordsPerPageChange: (nextPerPage) =>
                    visitWithFilters({ perPage: nextPerPage, page: 1 }),
                recordsPerPageOptions: [10, 25, 50, 100],
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
