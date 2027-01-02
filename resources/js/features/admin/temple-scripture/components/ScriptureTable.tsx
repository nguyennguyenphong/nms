import {
    useScriptureAdditionalColumns,
    useScriptureColumns,
} from '@/features/admin/temple-scripture/hooks';
import { SCRIPTURE_QUERY_TO_ACCESSOR } from '@/features/admin/temple-scripture/hooks/useTempleScripture';
import type {
    PaginatedData,
    TempleScripture,
    TempleScriptureFilters,
    TempleScriptureSortDirection,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface ScriptureTableProps {
    scriptures: PaginatedData<TempleScripture>;
    filters: TempleScriptureFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: TempleScriptureSortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function ScriptureTable({
    scriptures,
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
}: ScriptureTableProps) {
    const columns = useScriptureColumns();
    const additionalColumns = useScriptureAdditionalColumns();
    const { t } = useTranslation();

    return (
        <AdminResourceTable<TempleScripture>
            storeColumnsKey="admin-temple-scripture-columns-v2"
            items={scriptures}
            filters={{
                search: filters.search,
                sortBy: filters.sort_by,
                sortDir: filters.sort_dir,
                perPage: filters.per_page,
                page: scriptures.current_page,
            }}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={SCRIPTURE_QUERY_TO_ACCESSOR}
            accessorToQuery={SCRIPTURE_QUERY_TO_ACCESSOR}
            defaultSortBy="updated_at"
            minWidth={720}
            hideIndexColumn
            emptyTitle={t('templeScripture.noRecordsFound')}
            emptyDescription={t('templeScripture.emptyDescription')}
            searchLabel={t('templeScripture.search')}
            searchPlaceholder={t('templeScripture.placeholderSearch')}
            recordsPerPageLabel={t('templeScripture.perPage')}
            countLabel={t('templeScripture.countLabel')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearch}
            onResetFilters={onClearFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
