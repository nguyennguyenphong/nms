import { Group, Stack } from '@mantine/core';
import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    useTemplateAdditionalColumns,
    useTemplateColumns,
} from '@/features/admin/temple-notification-template/hooks';
import type {
    PaginatedData,
    SelectOption,
    TemplateColumnAccessor,
    TemplateFilters,
    TemplateSortBy,
    TemplateSortDirection,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import DataTable from '@/shared/ui/data-display/DataTable';

const QUERY_TO_SORT_ACCESSOR: Record<TemplateSortBy, TemplateColumnAccessor> = {
    id: 'id',
    name: 'name',
    slug: 'slug',
    channel: 'channel',
    isActive: 'is_active',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, TemplateSortBy> = {
    id: 'id',
    name: 'name',
    slug: 'slug',
    channel: 'channel',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

interface TemplateTableProps {
    templates: PaginatedData<TempleNotificationTemplate>;
    channels: SelectOption[];
    filters: TemplateFilters;
    locale: string;
    search: string;
    channel: string;
    isActive: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onChannelChange: (value: string | null) => void;
    onIsActiveChange: (value: string | null) => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: TemplateSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function TemplateTable({
    templates,
    channels,
    filters,
    locale,
    search,
    channel,
    isActive,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onChannelChange,
    onIsActiveChange,
    onClearFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
}: TemplateTableProps) {
    const rowOffset = (templates.current_page - 1) * templates.per_page;
    const columns = useTemplateColumns({ rowOffset });
    const additionalColumns = useTemplateAdditionalColumns();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleNotificationTemplate> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    const statusOptions: SelectOption[] = [
        { value: '1', label: t('templeNotificationTemplate.statusActive') },
        { value: '0', label: t('templeNotificationTemplate.statusInactive') },
    ];

    return (
        <Stack gap="sm">
            <Group gap="sm" wrap="wrap">
                <AppCombobox
                    placeholder={t('templeNotificationTemplate.allChannels')}
                    data={channels}
                    value={channel || null}
                    onChange={onChannelChange}
                    clearable
                    w={200}
                />
                <AppCombobox
                    placeholder={t('templeNotificationTemplate.allStatuses')}
                    data={statusOptions}
                    value={isActive !== '' ? isActive : null}
                    onChange={onIsActiveChange}
                    clearable
                    w={180}
                />
            </Group>

            <DataTable
                columns={columns}
                records={templates.data}
                idAccessor="id"
                storeColumnsKey="admin-temple-notification-template-columns-v1"
                minWidth={780}
                fetching={fetching}
                emptyTitle={t('templeNotificationTemplate.noRecordsFound')}
                emptyDescription={t('templeNotificationTemplate.emptyDescription')}
                search={{
                    value: search,
                    label: t('templeNotificationTemplate.search'),
                    placeholder: t('templeNotificationTemplate.placeholderSearch'),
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
                onSortStatusChange={(nextSort) => {
                    const rawSortBy = nextSort.sortKey ?? nextSort.columnAccessor;
                    if (typeof rawSortBy === 'string') {
                        onSortChange(
                            SORT_ACCESSOR_TO_QUERY[rawSortBy] ?? rawSortBy,
                            nextSort.direction,
                        );
                    }
                }}
                pagination={{
                    page: templates.current_page,
                    onPageChange,
                    totalRecords: templates.total,
                    recordsPerPage: templates.per_page,
                    onRecordsPerPageChange,
                    recordsPerPageOptions: [10, 25, 50, 100],
                    recordsPerPageLabel: t('templeNotificationTemplate.perPage'),
                    paginationText: ({ from, to, totalRecords }) =>
                        `${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNotificationTemplate.countLabel')}`,
                }}
            />
        </Stack>
    );
}
