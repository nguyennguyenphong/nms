import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/dharma-voice-category/constants';
import {
    useDharmaVoiceCategoryAdditionalColumns,
    useDharmaVoiceCategoryColumns,
} from '@/features/admin/dharma-voice-category/hooks';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryFilters,
    DharmaVoiceCategorySortDirection,
    PaginatedData,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface DharmaVoiceCategoryTableProps {
    categories: PaginatedData<DharmaVoiceCategory>;
    filters: DharmaVoiceCategoryFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (
        sortBy: string,
        direction: DharmaVoiceCategorySortDirection,
    ) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: DharmaVoiceCategory) => void;
    onDelete: (category: DharmaVoiceCategory) => void;
}

export default function DharmaVoiceCategoryTable({
    categories,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
    onEdit,
    onDelete,
}: DharmaVoiceCategoryTableProps) {
    const { t } = useTranslation();
    const columns = useDharmaVoiceCategoryColumns();
    const additionalColumns = useDharmaVoiceCategoryAdditionalColumns();

    return (
        <AdminResourceTable<DharmaVoiceCategory>
            storeColumnsKey="admin-dharma-voice-category-columns-v1"
            items={categories}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={720}
            emptyTitle={t('dharmaVoiceCategory.noRecordsFound')}
            emptyDescription={t('dharmaVoiceCategory.emptyDescription')}
            recordsPerPageLabel={t('dharmaVoiceCategory.perPage')}
            countLabel={t('dharmaVoiceCategory.countLabel')}
            searchLabel={t('dharmaVoiceCategory.search')}
            searchPlaceholder={t('dharmaVoiceCategory.placeholderSearch')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onEdit={onEdit}
            onDelete={onDelete}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
