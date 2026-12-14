import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import CampaignTable from '@/features/admin/temple-notification-campaign/components/CampaignTable';
import TempleNotificationCampaignStats from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignStats';
import { useTempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/hooks';
import type {
    CampaignCategoryOption,
    CampaignFilters,
    CampaignUrls,
    PaginatedData,
    SelectOption,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNotificationCampaignIndexProps {
    campaigns: PaginatedData<TempleNotificationCampaign>;
    totalCampaigns: number;
    totalDraft: number;
    totalScheduled: number;
    totalCompleted: number;
    totalDeleted: number;
    categories: CampaignCategoryOption[];
    statuses: SelectOption[];
    filters: CampaignFilters;
    urls: CampaignUrls & { create: string };
}

export default function TempleNotificationCampaignIndex({
    campaigns,
    totalCampaigns,
    totalDraft,
    totalScheduled,
    totalCompleted,
    totalDeleted,
    categories,
    statuses,
    filters,
    urls,
}: TempleNotificationCampaignIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        categoryId,
        status,
        fetching,
        hasActiveFilters,
        searchCampaigns,
        changeCategory,
        changeStatus,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useTempleNotificationCampaign({
        filters,
        indexUrl: urls.index,
        currentPage: campaigns.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.notificationsList')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationCampaignTitle')}
                    description={t('pageHeader.templeNotificationCampaignDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNotificationCampaign') },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <TempleNotificationCampaignStats
                    totalCampaigns={totalCampaigns}
                    totalDraft={totalDraft}
                    totalScheduled={totalScheduled}
                    totalCompleted={totalCompleted}
                    totalDeleted={totalDeleted}
                />

                <SectionCard padding="md">
                    <CampaignTable
                        campaigns={campaigns}
                        categories={categories}
                        statuses={statuses}
                        filters={filters}
                        locale={locale}
                        search={search}
                        categoryId={categoryId}
                        status={status}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchCampaigns}
                        onCategoryChange={changeCategory}
                        onStatusChange={changeStatus}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
