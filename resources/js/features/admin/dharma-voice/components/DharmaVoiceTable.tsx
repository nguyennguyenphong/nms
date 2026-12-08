import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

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
    DharmaVoiceCategoryOption,
    DharmaVoiceFilters,
    DharmaVoiceSortDirection,
    PaginatedData,
    SelectOption,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';
import SelectField from '@/shared/ui/forms/SelectField';

interface DharmaVoiceTableProps {
    voices: PaginatedData<DharmaVoice>;
    categories: DharmaVoiceCategoryOption[];
    mediaTypes: SelectOption[];
    statuses: SelectOption[];
    filters: DharmaVoiceFilters;
    locale: string;
    search: string;
    categoryId: string;
    type: string;
    status: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onCategoryChange: (value: string) => void;
    onTypeChange: (value: string) => void;
    onStatusChange: (value: string) => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: DharmaVoiceSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (voice: DharmaVoice) => void;
    onDelete: (voice: DharmaVoice) => void;
}

export default function DharmaVoiceTable({
    voices,
    categories,
    mediaTypes,
    statuses,
    filters,
    locale,
    search,
    categoryId,
    type,
    status,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onCategoryChange,
    onTypeChange,
    onStatusChange,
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
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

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
            filters={
                <>
                    <SelectField
                        label={t('dharmaVoice.category')}
                        placeholder={t('dharmaVoice.allCategories')}
                        data={categories.map((category) => ({
                            value: String(category.id),
                            label: category.dharma_category_name,
                        }))}
                        value={categoryId || null}
                        clearable
                        onChange={(value) => onCategoryChange(value ?? '')}
                    />
                    <SelectField
                        label={t('dharmaVoice.type')}
                        placeholder={t('dharmaVoice.allTypes')}
                        data={mediaTypes}
                        value={type || null}
                        clearable
                        onChange={(value) => onTypeChange(value ?? '')}
                    />
                    <SelectField
                        label={t('dharmaVoice.status')}
                        placeholder={t('dharmaVoice.allStatuses')}
                        data={statuses}
                        value={status || null}
                        clearable
                        onChange={(value) => onStatusChange(value ?? '')}
                    />
                </>
            }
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
