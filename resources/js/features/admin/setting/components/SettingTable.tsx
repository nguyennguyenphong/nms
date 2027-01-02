import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/setting/constants';
import {
    useSettingAdditionalColumns,
    useSettingColumns,
} from '@/features/admin/setting/hooks';
import type {
    PaginatedData,
    SettingFilters,
    SettingItem,
    SortDirection,
} from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface SettingTableProps {
    settings: PaginatedData<SettingItem>;
    filters: SettingFilters;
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

export default function SettingTable({
    settings,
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
}: SettingTableProps) {
    const { t } = useTranslation();
    const columns = useSettingColumns();
    const additionalColumns = useSettingAdditionalColumns();

    return (
        <AdminResourceTable<SettingItem>
            storeColumnsKey="admin-settings-columns-v1"
            items={settings}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={780}
            emptyTitle={t('setting.table.emptyTitle')}
            emptyDescription={t('setting.table.emptyDescription')}
            searchLabel={t('setting.table.search')}
            searchPlaceholder={t('setting.table.placeholderSearch')}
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
