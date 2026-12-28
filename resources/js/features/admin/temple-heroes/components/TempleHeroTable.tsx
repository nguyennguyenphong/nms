import {
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-heroes/constants';
import {
    useHeroAdditionalColumns,
    useHeroColumns,
} from '@/features/admin/temple-heroes/hooks';
import type { TempleHeroItem } from '@/features/admin/temple-heroes/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleHeroTableProps {
    items: ResourcePaginatedData<TempleHeroItem>;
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

export default function TempleHeroTable({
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
}: TempleHeroTableProps) {
    const { t } = useTranslation();
    const columns = useHeroColumns();
    const additionalColumns = useHeroAdditionalColumns();

    return (
        <AdminResourceTable<TempleHeroItem>
            storeColumnsKey="temple-heroes-table-v2"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            emptyTitle={t('templeHeroes.emptyTitle')}
            emptyDescription={t('templeHeroes.emptyDescription')}
            searchLabel={t('templeHeroes.searchLabel')}
            searchPlaceholder={t('templeHeroes.searchPlaceholder')}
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
