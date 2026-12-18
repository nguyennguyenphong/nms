import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useTempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/hooks';
import type {
    CampaignFilters,
    CampaignUrls,
    PaginatedData,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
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
    filters: CampaignFilters;
    urls: CampaignUrls & { create: string };
}

const TempleNotificationCampaignStats = lazy(
    () => import('@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignStats'),
);

const CampaignTable = lazy(
    () => import('@/features/admin/temple-notification-campaign/components/CampaignTable'),
);

export default function TempleNotificationCampaignIndex({
    campaigns,
    totalCampaigns,
    totalDraft,
    totalScheduled,
    totalCompleted,
    totalDeleted,
    filters,
    urls,
}: TempleNotificationCampaignIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchCampaigns,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
    } = useTempleNotificationCampaign({
        filters,
        indexUrl: urls.index,
        currentPage: campaigns.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.notificationsList')}>
            <AppStack>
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

                <LazySection height={104}>
                    <TempleNotificationCampaignStats
                    totalCampaigns={totalCampaigns}
                    totalDraft={totalDraft}
                    totalScheduled={totalScheduled}
                    totalCompleted={totalCompleted}
                    totalDeleted={totalDeleted}
                />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <CampaignTable
                        campaigns={campaigns}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchCampaigns}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={changePage}
                        onRecordsPerPageChange={changeRecordsPerPage}
                        onEdit={navigateToDetail}
                        onDelete={navigateToDelete}
                    />
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
