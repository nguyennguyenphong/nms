import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/permission-role/constants';
import {
    usePermissionRoleAdditionalColumns,
    usePermissionRoleColumns,
} from '@/features/admin/permission-role/hooks';
import type {
    PaginatedData,
    PermissionRoleFilters,
    PermissionRoleItem,
    SortDirection,
} from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface PermissionRoleTableProps {
    permissionRoles: PaginatedData<PermissionRoleItem>;
    filters: PermissionRoleFilters;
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

export default function PermissionRoleTable({
    permissionRoles,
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
}: PermissionRoleTableProps) {
    const { t } = useTranslation();
    const columns = usePermissionRoleColumns();
    const additionalColumns = usePermissionRoleAdditionalColumns();

    return (
        <AdminResourceTable<PermissionRoleItem>
            storeColumnsKey="admin-permission-roles-columns-v2"
            items={permissionRoles}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('permissionRole.table.emptyTitle')}
            emptyDescription={t('permissionRole.table.emptyDescription')}
            searchLabel={t('permissionRole.table.search')}
            searchPlaceholder={t('permissionRole.table.placeholderSearch')}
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
