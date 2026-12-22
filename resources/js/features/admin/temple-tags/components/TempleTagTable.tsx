import {
    ACCESSOR_TO_QUERY,
    QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-tags/constants';
import {
    useTempleTagAdditionalColumns,
    useTempleTagColumns,
} from '@/features/admin/temple-tags/hooks';
import type { TempleTagItem } from '@/features/admin/temple-tags/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleTagTableProps {
    items: ResourcePaginatedData<TempleTagItem>;
    filters: BaseResourceFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, sortDir: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (perPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function TempleTagTable({
    items,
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
}: TempleTagTableProps) {
    const { t } = useTranslation();
    const baseColumns = useTempleTagColumns();
    const additionalColumns = useTempleTagAdditionalColumns();

    return (
        <AdminResourceTable<TempleTagItem>
            storeColumnsKey="temple-tags-table"
            items={items}
            filters={filters}
            columns={baseColumns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle={t('templeTags.emptyTitle')}
            emptyDescription={t('templeTags.emptyDescription')}
            searchLabel={t('templeTags.searchLabel')}
            searchPlaceholder={t('templeTags.searchPlaceholder')}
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
