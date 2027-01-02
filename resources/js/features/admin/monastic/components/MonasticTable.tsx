import { router } from '@inertiajs/react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/monastic/constants';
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface MonasticTableProps {
    monastics: PaginatedData<MonasticItem>;
    filters: MonasticFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function MonasticTable({
    monastics,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: MonasticTableProps) {
    const { t } = useTranslation();
    const columns = useMonasticColumns();
    const additionalColumns = useMonasticAdditionalColumns();

    return (
        <AdminResourceTable<MonasticItem>
            storeColumnsKey="admin-monastics-columns-v7"
            items={monastics}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('monastic.table.emptyTitle')}
            emptyDescription={t('monastic.table.emptyDescription')}
            searchLabel={t('monastic.table.search')}
            searchPlaceholder={t('monastic.table.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onEdit={(row) => router.visit(row.detail_url)}
            onDelete={(row) => router.visit(row.delete_confirmation_url)}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
