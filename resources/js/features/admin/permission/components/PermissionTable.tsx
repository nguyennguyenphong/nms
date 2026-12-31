import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/permission/constants';
import {
    usePermissionAdditionalColumns,
    usePermissionColumns,
} from '@/features/admin/permission/hooks';
import type {
    PaginatedData,
    PermissionFilters,
    PermissionItem,
    SortDirection,
} from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface PermissionTableProps {
    permissions: PaginatedData<PermissionItem>;
    filters: PermissionFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: SortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function PermissionTable({
    permissions,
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
}: PermissionTableProps) {
    const { t } = useTranslation();
    const columns = usePermissionColumns();
    const additionalColumns = usePermissionAdditionalColumns();

    return (
        <AdminResourceTable<PermissionItem>
            storeColumnsKey="admin-permissions-columns-v3"
            items={permissions}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('permission.table.emptyTitle')}
            emptyDescription={t('permission.table.emptyDescription')}
            searchLabel={t('permission.table.search')}
            searchPlaceholder={t('permission.table.placeholderSearch')}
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
