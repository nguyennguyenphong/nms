import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface DharmaVoiceTableProps {
    voices: PaginatedData<DharmaVoice>;
    filters: DharmaVoiceFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: DharmaVoiceSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (voice: DharmaVoice) => void;
    onDelete: (voice: DharmaVoice) => void;
}

export default function DharmaVoiceTable({
    voices,
    filters,
    locale: _locale,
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
}: DharmaVoiceTableProps) {
    const { t } = useTranslation();
    const rowOffset = (voices.current_page - 1) * voices.per_page;
    const columns = useDharmaVoiceColumns({ rowOffset });
    const additionalColumns = useDharmaVoiceAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<DharmaVoice> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={voices.data}
            idAccessor="id"
            storeColumnsKey="admin-dharma-voice-columns-v1"
            minWidth={780}
            fetching={fetching}
            emptyTitle={t('dharmaVoice.noRecordsFound')}
            emptyDescription={t('dharmaVoice.emptyDescription')}
            search={{
                value: search,
                label: t('dharmaVoice.search'),
                placeholder: t('dharmaVoice.placeholderSearch'),
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onClearFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(statusValue) => {
                const sortBy = statusValue.sortKey ?? statusValue.columnAccessor;

                if (typeof sortBy === 'string') {
                    onSortChange(sortBy, statusValue.direction);
                }
            }}
            pagination={{
                page: voices.current_page,
                onPageChange,
                totalRecords: voices.total,
                recordsPerPage: voices.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('dharmaVoice.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('dharmaVoice.countLabel')}`,
            }}
        />
    );
}
