import { router } from '@inertiajs/react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/buddhist/constants';
import {
    useBuddhistAdditionalColumns,
    useBuddhistColumns,
} from '@/features/admin/buddhist/hooks';
import type {
    BuddhistFilters,
    BuddhistItem,
    BuddhistSortDirection,
    PaginatedData,
} from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface BuddhistTableProps {
    buddhists: PaginatedData<BuddhistItem>;
    filters: BuddhistFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: BuddhistSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function BuddhistTable({
    buddhists,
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
}: BuddhistTableProps) {
    const { t } = useTranslation();
    const columns = useBuddhistColumns();
    const additionalColumns = useBuddhistAdditionalColumns();

    return (
        <AdminResourceTable<BuddhistItem>
            storeColumnsKey="admin-buddhists-columns-v1"
            items={buddhists}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('buddhist.table.emptyTitle')}
            emptyDescription={t('buddhist.table.emptyDescription')}
            searchLabel={t('buddhist.table.search')}
            searchPlaceholder={t('buddhist.table.placeholderSearch')}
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
