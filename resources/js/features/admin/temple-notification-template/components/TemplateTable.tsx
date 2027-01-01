import {
    useTemplateAdditionalColumns,
    useTemplateColumns,
} from '@/features/admin/temple-notification-template/hooks';
import type {
    PaginatedData,
    TemplateColumnAccessor,
    TemplateFilters,
    TemplateSortBy,
    TemplateSortDirection,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

const QUERY_TO_SORT_ACCESSOR: Record<TemplateSortBy, TemplateColumnAccessor> = {
    id: 'id',
    name: 'name',
    slug: 'slug',
    channel: 'channel',
    isActive: 'is_active',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, TemplateSortBy> = {
    id: 'id',
    name: 'name',
    slug: 'slug',
    channel: 'channel',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

interface TemplateTableProps {
    templates: PaginatedData<TempleNotificationTemplate>;
    filters: TemplateFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: TemplateSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (template: TempleNotificationTemplate) => void;
    onDelete: (template: TempleNotificationTemplate) => void;
}

export default function TemplateTable({
    templates,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onClearFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
    onEdit,
    onDelete,
}: TemplateTableProps) {
    const rowOffset = (templates.current_page - 1) * templates.per_page;
    const columns = useTemplateColumns({ rowOffset });
    const additionalColumns = useTemplateAdditionalColumns({ onEdit, onDelete });
    const { t } = useTranslation();

    return (
        <AdminResourceTable<TempleNotificationTemplate>
            storeColumnsKey="admin-temple-notification-template-columns-v1"
            items={templates}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={780}
            hideIndexColumn
            emptyTitle={t('templeNotificationTemplate.noRecordsFound')}
            emptyDescription={t('templeNotificationTemplate.emptyDescription')}
            searchLabel={t('templeNotificationTemplate.search')}
            searchPlaceholder={t(
                'templeNotificationTemplate.placeholderSearch',
            )}
            recordsPerPageLabel={t('templeNotificationTemplate.perPage')}
            countLabel={t('templeNotificationTemplate.countLabel')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearch}
            onResetFilters={onClearFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
            onEdit={onEdit}
            onDelete={onDelete}
        />
    );
}
