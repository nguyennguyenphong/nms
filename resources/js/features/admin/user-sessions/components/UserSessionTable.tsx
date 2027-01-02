import {
    USER_SESSION_ACCESSOR_TO_QUERY,
    USER_SESSION_QUERY_TO_ACCESSOR,
} from '@/features/admin/user-sessions/constants';
import {
    useUserSessionAdditionalColumns,
    useUserSessionColumns,
} from '@/features/admin/user-sessions/hooks';
import type { UserSessionItem } from '@/features/admin/user-sessions/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface UserSessionTableProps {
    items: ResourcePaginatedData<UserSessionItem>;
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

export default function UserSessionTable({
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
}: UserSessionTableProps) {
    const { t } = useTranslation();
    const columns = useUserSessionColumns();
    const additionalColumns = useUserSessionAdditionalColumns();

    return (
        <AdminResourceTable
            storeColumnsKey="admin-user-sessions-table"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            search={search}
            searchLabel={t('userSessions.searchLabel')}
            searchPlaceholder={t('userSessions.searchPlaceholder')}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            emptyTitle={t('userSessions.emptyTitle')}
            emptyDescription={t('userSessions.emptyDescription')}
            queryToAccessor={USER_SESSION_QUERY_TO_ACCESSOR}
            accessorToQuery={USER_SESSION_ACCESSOR_TO_QUERY}
            defaultSortBy="lastActivityAt"
            showUpdatedAtColumn={false}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
