import {
    useCampaignAdditionalColumns,
    useCampaignColumns,
} from '@/features/admin/temple-notification-campaign/hooks';
import type {
    CampaignColumnAccessor,
    CampaignFilters,
    CampaignSortBy,
    CampaignSortDirection,
    PaginatedData,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';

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

interface CampaignTableProps {
    campaigns: PaginatedData<TempleNotificationCampaign>;
    filters: CampaignFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearch: () => void;
    onClearFilters: () => void;
    onSortChange: (sortBy: string, direction: CampaignSortDirection) => void;
    onPageChange: (page: number) => void;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    onEdit: (campaign: TempleNotificationCampaign) => void;
    onDelete: (campaign: TempleNotificationCampaign) => void;
}

export default function CampaignTable({
    campaigns,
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
    onEdit,
    onDelete,
}: CampaignTableProps) {
    const rowOffset = (campaigns.current_page - 1) * campaigns.per_page;
    const columns = useCampaignColumns({ rowOffset });
    const additionalColumns = useCampaignAdditionalColumns({ onEdit, onDelete });
    const { t } = useTranslation();

    return (
        <AdminResourceTable<TempleNotificationCampaign>
            storeColumnsKey="admin-temple-notification-campaign-columns-v1"
            items={campaigns}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={QUERY_TO_SORT_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            minWidth={840}
            hideIndexColumn
            emptyTitle={t('templeNotificationCampaign.noRecordsFound')}
            emptyDescription={t('templeNotificationCampaign.emptyDescription')}
            searchLabel={t('templeNotificationCampaign.search')}
            searchPlaceholder={t(
                'templeNotificationCampaign.placeholderSearch',
            )}
            recordsPerPageLabel={t('templeNotificationCampaign.perPage')}
            countLabel={t('templeNotificationCampaign.countLabel')}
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
