import {
    ACCESSOR_TO_QUERY,
    QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-menus/constants';
import {
    useTempleMenuAdditionalColumns,
    useTempleMenuColumns,
} from '@/features/admin/temple-menus/hooks';
import type { TempleMenuItem } from '@/features/admin/temple-menus/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleMenuTableProps {
    items: ResourcePaginatedData<TempleMenuItem>;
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

export default function TempleMenuTable({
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
}: TempleMenuTableProps) {
    const { t } = useTranslation();
    const columns = useTempleMenuColumns();
    const extraAdditionalColumns = useTempleMenuAdditionalColumns();

    return (
        <AdminResourceTable<TempleMenuItem>
            storeColumnsKey="temple-menus-table-v5"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={extraAdditionalColumns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            defaultSortBy="displayOrder"
            defaultSortDir="asc"
            emptyTitle={t('templeMenus.emptyTitle')}
            emptyDescription={t('templeMenus.emptyDescription')}
            searchLabel={t('templeMenus.searchLabel')}
            searchPlaceholder={t('templeMenus.searchPlaceholder')}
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
