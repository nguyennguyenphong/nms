import { Group, Stack } from '@mantine/core';
import type { DataTableSortStatus } from 'mantine-datatable';
import { useMemo } from 'react';

import {
    useCampaignAdditionalColumns,
    useCampaignColumns,
} from '@/features/admin/temple-notification-campaign/hooks';
import type {
    CampaignCategoryOption,
    CampaignColumnAccessor,
    CampaignFilters,
    CampaignSortBy,
    CampaignSortDirection,
    PaginatedData,
    SelectOption,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';

const QUERY_TO_SORT_ACCESSOR: Record<CampaignSortBy, CampaignColumnAccessor> = {
    id: 'id',
    title: 'title',
    channel: 'channel',
    targetType: 'target_type',
    scheduleType: 'schedule_type',
    scheduledAt: 'scheduled_at',
    sentAt: 'sent_at',
    status: 'status',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

const SORT_ACCESSOR_TO_QUERY: Record<string, CampaignSortBy> = {
    id: 'id',
    title: 'title',
    channel: 'channel',
    target_type: 'targetType',
    schedule_type: 'scheduleType',
    scheduled_at: 'scheduledAt',
    sent_at: 'sentAt',
    status: 'status',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import DataTable from '@/shared/ui/data-display/DataTable';

interface CampaignTableProps {
    campaigns: PaginatedData<TempleNotificationCampaign>;
    categories: CampaignCategoryOption[];
    statuses: SelectOption[];
    filters: CampaignFilters;
    locale: string;
    search: string;
    categoryId: string;
    status: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onCategoryChange: (value: string | null) => void;
    onStatusChange: (value: string | null) => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: CampaignSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
}

export default function CampaignTable({
    campaigns,
    categories,
    statuses,
    filters,
    locale,
    search,
    categoryId,
    status,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearch,
    onCategoryChange,
    onStatusChange,
    onClearFilters,
    onSortChange,
    onPageChange,
    onRecordsPerPageChange,
}: CampaignTableProps) {
    const rowOffset = (campaigns.current_page - 1) * campaigns.per_page;
    const columns = useCampaignColumns({ rowOffset });
    const additionalColumns = useCampaignAdditionalColumns();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
    const { t } = useTranslation();

    const sortStatus: DataTableSortStatus<TempleNotificationCampaign> = {
        columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? 'updated_at',
        direction: filters.sortDir,
    };

    return (
        <Stack gap="sm">
            <Group gap="sm" wrap="wrap">
                <AppCombobox
                    placeholder={t('templeNotificationCampaign.allCategories')}
                    data={categories.map((cat) => ({
                        value: String(cat.id),
                        label: cat.notification_category_name,
                    }))}
                    value={categoryId || null}
                    onChange={onCategoryChange}
                    clearable
                    searchable
                    w={220}
                />
                <AppCombobox
                    placeholder={t('templeNotificationCampaign.allStatuses')}
                    data={statuses}
                    value={status || null}
                    onChange={onStatusChange}
                    clearable
                    w={180}
                />
            </Group>

            <DataTable
                columns={columns}
                records={campaigns.data}
                idAccessor="id"
                storeColumnsKey="admin-temple-notification-campaign-columns-v1"
                minWidth={840}
                fetching={fetching}
                emptyTitle={t('templeNotificationCampaign.noRecordsFound')}
                emptyDescription={t('templeNotificationCampaign.emptyDescription')}
                search={{
                    value: search,
                    label: t('templeNotificationCampaign.search'),
                    placeholder: t('templeNotificationCampaign.placeholderSearch'),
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
                    page: campaigns.current_page,
                    onPageChange,
                    totalRecords: campaigns.total,
                    recordsPerPage: campaigns.per_page,
                    onRecordsPerPageChange,
                    recordsPerPageOptions: [10, 25, 50, 100],
                    recordsPerPageLabel: t('templeNotificationCampaign.perPage'),
                    paginationText: ({ from, to, totalRecords }) =>
                        `${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t('templeNotificationCampaign.countLabel')}`,
                }}
            />
        </Stack>
    );
}
