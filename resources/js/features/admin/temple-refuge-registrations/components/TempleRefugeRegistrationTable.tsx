import {
    REFUGE_ACCESSOR_TO_QUERY,
    REFUGE_QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-refuge-registrations/constants';
import {
    useTempleRefugeRegistrationAdditionalColumns,
    useTempleRefugeRegistrationColumns,
} from '@/features/admin/temple-refuge-registrations/hooks';
import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleRefugeRegistrationTableProps {
    items: ResourcePaginatedData<TempleRefugeRegistrationItem>;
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

export default function TempleRefugeRegistrationTable({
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
}: TempleRefugeRegistrationTableProps) {
    const { t } = useTranslation();
    const columns = useTempleRefugeRegistrationColumns();
    const additionalColumns = useTempleRefugeRegistrationAdditionalColumns();

    return (
        <AdminResourceTable
            storeColumnsKey="admin-temple-refuge-registrations-table"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            search={search}
            searchLabel={t('templeRefugeRegistrations.searchLabel')}
            searchPlaceholder={t('templeRefugeRegistrations.searchPlaceholder')}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            emptyTitle={t('templeRefugeRegistrations.emptyTitle')}
            emptyDescription={t('templeRefugeRegistrations.emptyDescription')}
            queryToAccessor={REFUGE_QUERY_TO_ACCESSOR}
            accessorToQuery={REFUGE_ACCESSOR_TO_QUERY}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
