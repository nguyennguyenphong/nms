import { router } from '@inertiajs/react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/user/constants';
import {
    useUserAdditionalColumns,
    useUserColumns,
} from '@/features/admin/user/hooks';
import type {
    PaginatedData,
    UserFilters,
    UserItem,
    UserSortDirection,
} from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface UserTableProps {
    users: PaginatedData<UserItem>;
    filters: UserFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: UserSortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function UserTable({
    users,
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
}: UserTableProps) {
    const { t } = useTranslation();
    const columns = useUserColumns();
    const additionalColumns = useUserAdditionalColumns();

    return (
        <AdminResourceTable<UserItem>
            storeColumnsKey="admin-users-columns-v1"
            items={users}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            onEdit={(record) => router.visit(record.detail_url)}
            onDelete={(record) => router.visit(record.delete_confirmation_url)}
            emptyTitle={t('user.table.emptyTitle')}
            emptyDescription={t('user.table.emptyDescription')}
            searchLabel={t('user.table.search')}
            searchPlaceholder={t('user.table.placeholderSearch')}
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
