import {
    ACCESSOR_TO_QUERY,
    QUERY_TO_ACCESSOR,
} from '@/features/admin/role-menu-permissions/constants';
import {
    useRoleMenuPermissionAdditionalColumns,
    useRoleMenuPermissionColumns,
} from '@/features/admin/role-menu-permissions/hooks';
import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface RoleMenuPermissionTableProps {
    items: ResourcePaginatedData<RoleMenuPermissionItem>;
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

export default function RoleMenuPermissionTable({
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
}: RoleMenuPermissionTableProps) {
    const { t } = useTranslation();
    const columns = useRoleMenuPermissionColumns();
    const extraAdditionalColumns = useRoleMenuPermissionAdditionalColumns();

    return (
        <AdminResourceTable<RoleMenuPermissionItem>
            storeColumnsKey="role-menu-permissions-table-v2"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={extraAdditionalColumns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle={t('roleMenuPermissions.emptyTitle')}
            emptyDescription={t('roleMenuPermissions.emptyDescription')}
            searchLabel={t('roleMenuPermissions.searchLabel')}
            searchPlaceholder={t('roleMenuPermissions.searchPlaceholder')}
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
