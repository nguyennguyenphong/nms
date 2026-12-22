import {
    ACCESSOR_TO_QUERY,
    QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-achievements/constants';
import {
    useTempleAchievementAdditionalColumns,
    useTempleAchievementColumns,
} from '@/features/admin/temple-achievements/hooks';
import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleAchievementTableProps {
    items: ResourcePaginatedData<TempleAchievementItem>;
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

export default function TempleAchievementTable({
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
}: TempleAchievementTableProps) {
    const { t } = useTranslation();
    const baseColumns = useTempleAchievementColumns();
    const additionalColumns = useTempleAchievementAdditionalColumns();

    return (
        <AdminResourceTable<TempleAchievementItem>
            storeColumnsKey="temple-achievements-table"
            items={items}
            filters={filters}
            columns={baseColumns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle={t('templeAchievements.emptyTitle')}
            emptyDescription={t('templeAchievements.emptyDescription')}
            searchLabel={t('templeAchievements.searchLabel')}
            searchPlaceholder={t('templeAchievements.searchPlaceholder')}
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
