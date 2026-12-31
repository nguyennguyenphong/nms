import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    QUERY_TO_SORT_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/dharma-voice/constants';
import {
    useDharmaVoiceAdditionalColumns,
    useDharmaVoiceColumns,
} from '@/features/admin/dharma-voice/hooks';
import type {
    DharmaVoice,
    DharmaVoiceFilters,
    DharmaVoiceSortDirection,
    PaginatedData,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

interface DharmaVoiceTableProps {
    voices: PaginatedData<DharmaVoice>;
    filters: DharmaVoiceFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: DharmaVoiceSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (voice: DharmaVoice) => void;
    onDelete: (voice: DharmaVoice) => void;
}

export default function DharmaVoiceTable({
    voices,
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
}: DharmaVoiceTableProps) {
    const { t } = useTranslation();
    const columns = useDharmaVoiceColumns();
    const additionalColumns = useDharmaVoiceAdditionalColumns();

    return (
        <AdminResourceTable<DharmaVoice>
            storeColumnsKey="admin-dharma-voice-columns-v1"
            items={voices}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={780}
            emptyTitle={t('dharmaVoice.noRecordsFound')}
            emptyDescription={t('dharmaVoice.emptyDescription')}
            recordsPerPageLabel={t('dharmaVoice.perPage')}
            countLabel={t('dharmaVoice.countLabel')}
            searchLabel={t('dharmaVoice.search')}
            searchPlaceholder={t('dharmaVoice.placeholderSearch')}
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
