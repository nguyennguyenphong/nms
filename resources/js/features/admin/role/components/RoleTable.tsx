import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/role/constants';
import {
    useRoleAdditionalColumns,
    useRoleColumns,
} from '@/features/admin/role/hooks';
import type {
    PaginatedData,
    RoleFilters,
    RoleItem,
    SortDirection,
} from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface RoleTableProps {
    roles: PaginatedData<RoleItem>;
    filters: RoleFilters;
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

export default function RoleTable({
    roles,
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
}: RoleTableProps) {
    const { t } = useTranslation();
    const columns = useRoleColumns();
    const additionalColumns = useRoleAdditionalColumns();

    return (
        <AdminResourceTable<RoleItem>
            storeColumnsKey="admin-roles-columns-v2"
            items={roles}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('role.table.emptyTitle')}
            emptyDescription={t('role.table.emptyDescription')}
            searchLabel={t('role.table.search')}
            searchPlaceholder={t('role.table.placeholderSearch')}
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
