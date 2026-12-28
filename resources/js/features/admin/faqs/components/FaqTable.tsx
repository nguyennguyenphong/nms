import {
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/faqs/constants';
import {
    useFaqAdditionalColumns,
    useFaqColumns,
} from '@/features/admin/faqs/hooks';
import type { FaqItem } from '@/features/admin/faqs/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface FaqTableProps {
    items: ResourcePaginatedData<FaqItem>;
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

export default function FaqTable({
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
}: FaqTableProps) {
    const { t } = useTranslation();
    const columns = useFaqColumns();
    const additionalColumns = useFaqAdditionalColumns();

    return (
        <AdminResourceTable<FaqItem>
            storeColumnsKey="faqs-table-v2"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            emptyTitle={t('faqs.emptyTitle')}
            emptyDescription={t('faqs.emptyDescription')}
            searchLabel={t('faqs.searchLabel')}
            searchPlaceholder={t('faqs.searchPlaceholder')}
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
