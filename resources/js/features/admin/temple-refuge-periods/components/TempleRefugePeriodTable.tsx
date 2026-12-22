import {
    REFUGE_PERIOD_ACCESSOR_TO_QUERY,
    REFUGE_PERIOD_QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-refuge-periods/constants';
import {
    useTempleRefugePeriodAdditionalColumns,
    useTempleRefugePeriodColumns,
} from '@/features/admin/temple-refuge-periods/hooks';
import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleRefugePeriodTableProps {
    items: ResourcePaginatedData<TempleRefugePeriodRecord>;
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

export default function TempleRefugePeriodTable({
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
}: TempleRefugePeriodTableProps) {
    const { t } = useTranslation();
    const columns = useTempleRefugePeriodColumns();
    const additionalColumns = useTempleRefugePeriodAdditionalColumns();

    return (
        <AdminResourceTable
            storeColumnsKey="admin-temple-refuge-periods-table"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            search={search}
            searchLabel={t('templeRefugePeriods.searchLabel')}
            searchPlaceholder={t('templeRefugePeriods.searchPlaceholder')}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            emptyTitle={t('templeRefugePeriods.emptyTitle')}
            emptyDescription={t('templeRefugePeriods.emptyDescription')}
            queryToAccessor={REFUGE_PERIOD_QUERY_TO_ACCESSOR}
            accessorToQuery={REFUGE_PERIOD_ACCESSOR_TO_QUERY}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
