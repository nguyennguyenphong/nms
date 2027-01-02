import {
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/retreat/constants';
import {
    useRetreatAdditionalColumns,
    useRetreatColumns,
} from '@/features/admin/retreat/hooks';
import type {
    PaginatedData,
    Retreat,
    RetreatFilters,
    RetreatSortDirection,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface RetreatTableProps {
    retreats: PaginatedData<Retreat>;
    filters: RetreatFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: RetreatSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (retreat: Retreat) => void;
    onDelete: (retreat: Retreat) => void;
}

export default function RetreatTable({
    retreats,
    filters,
    locale,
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
}: RetreatTableProps) {
    const { t } = useTranslation();
    const rowOffset = (retreats.current_page - 1) * retreats.per_page;
    const columns = useRetreatColumns({ rowOffset });
    const additionalColumns = useRetreatAdditionalColumns({
        locale,
        onEdit,
        onDelete,
    });

    return (
        <AdminResourceTable<Retreat>
            storeColumnsKey="admin-retreat-columns-v1"
            items={retreats}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('retreat.emptyTitle')}
            emptyDescription={t('retreat.emptyDescription')}
            searchLabel={t('retreat.search')}
            searchPlaceholder={t('retreat.placeholderSearch')}
            recordsPerPageLabel={t('retreat.perPage')}
            countLabel={t('retreat.countLabel')}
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
