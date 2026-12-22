import {
    EXPORT_TEMPLATE_ACCESSOR_TO_QUERY,
    EXPORT_TEMPLATE_QUERY_TO_ACCESSOR,
} from '@/features/admin/export-templates/constants';
import {
    useExportTemplateAdditionalColumns,
    useExportTemplateColumns,
} from '@/features/admin/export-templates/hooks';
import type { ExportTemplateItem } from '@/features/admin/export-templates/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface ExportTemplateTableProps {
    items: ResourcePaginatedData<ExportTemplateItem>;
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

export default function ExportTemplateTable({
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
}: ExportTemplateTableProps) {
    const { t } = useTranslation();
    const columns = useExportTemplateColumns();
    const additionalColumns = useExportTemplateAdditionalColumns();

    return (
        <AdminResourceTable
            storeColumnsKey="admin-export-templates-table"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            search={search}
            searchLabel={t('exportTemplates.searchLabel')}
            searchPlaceholder={t('exportTemplates.searchPlaceholder')}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            emptyTitle={t('exportTemplates.emptyTitle')}
            emptyDescription={t('exportTemplates.emptyDescription')}
            queryToAccessor={EXPORT_TEMPLATE_QUERY_TO_ACCESSOR}
            accessorToQuery={EXPORT_TEMPLATE_ACCESSOR_TO_QUERY}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
