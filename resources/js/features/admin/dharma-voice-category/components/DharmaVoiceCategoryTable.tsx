import type { DataTableSortStatus } from 'mantine-datatable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import {
    PER_PAGE_OPTIONS,
    QUERY_TO_SORT_ACCESSOR,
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
import DataTable from '@/shared/ui/data-display/DataTable';

interface DharmaVoiceCategoryTableProps {
    categories: PaginatedData<DharmaVoiceCategory>;
    filters: DharmaVoiceCategoryFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: DharmaVoiceCategorySortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (category: DharmaVoiceCategory) => void;
    onDelete: (category: DharmaVoiceCategory) => void;
}

export default function DharmaVoiceCategoryTable({
    categories,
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
}: DharmaVoiceCategoryTableProps) {
    const { t } = useTranslation();
    const rowOffset = (categories.current_page - 1) * categories.per_page;
    const columns = useDharmaVoiceCategoryColumns({ rowOffset });
    const additionalColumns = useDharmaVoiceCategoryAdditionalColumns({ onEdit, onDelete });
    const { numberFormat } = useSystemFormat();

    const sortStatus: DataTableSortStatus<DharmaVoiceCategory> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <DataTable
            columns={columns}
            records={categories.data}
            idAccessor="id"
            storeColumnsKey="admin-dharma-voice-category-columns-v1"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('dharmaVoiceCategory.noRecordsFound')}
            emptyDescription={t('dharmaVoiceCategory.emptyDescription')}
            search={{
                value: search,
                label: t('dharmaVoiceCategory.search'),
                placeholder: t('dharmaVoiceCategory.placeholderSearch'),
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
            onSortStatusChange={(status) => {
                const sortBy = status.sortKey ?? status.columnAccessor;

                if (typeof sortBy === 'string') {
                    onSortChange(sortBy, status.direction);
                }
            }}
            pagination={{
                page: categories.current_page,
                onPageChange,
                totalRecords: categories.total,
                recordsPerPage: categories.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                recordsPerPageLabel: t('dharmaVoiceCategory.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('dharmaVoiceCategory.countLabel')}`,
            }}
        />
    );
}
