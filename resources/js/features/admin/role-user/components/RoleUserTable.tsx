import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role-user/constants';
import {
    useRoleUserAdditionalColumns,
    useRoleUserColumns,
} from '@/features/admin/role-user/hooks';
import type {
    PaginatedData,
    RoleUserFilters,
    RoleUserItem,
    SortDirection,
} from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface RoleUserTableProps {
    roleUsers: PaginatedData<RoleUserItem>;
    filters: RoleUserFilters;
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

export default function RoleUserTable({
    roleUsers,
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
}: RoleUserTableProps) {
    const { t } = useTranslation();
    const columns = useRoleUserColumns();
    const additionalColumns = useRoleUserAdditionalColumns();

    return (
        <AdminResourceTable<RoleUserItem>
            storeColumnsKey="admin-role-users-columns-v2"
            items={roleUsers}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('roleUser.table.emptyTitle')}
            emptyDescription={t('roleUser.table.emptyDescription')}
            searchLabel={t('roleUser.table.search')}
            searchPlaceholder={t('roleUser.table.placeholderSearch')}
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
