import { SimpleGrid, Stack } from '@mantine/core';
import { lazy } from 'react';

import type { DashboardProps } from '@/features/admin/dashboard/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from '@/shared/i18n';

const numberFormat = new Intl.NumberFormat('vi-VN');

const MetricCard = lazy(() => import('@/features/admin/dashboard/components/MetricCard'));
const MemberRatioCard = lazy(() => import('@/features/admin/dashboard/components/MemberRatioCard'));
const RecentActivityCard = lazy(() => import('@/features/admin/dashboard/components/RecentActivityCard'));
const TopNewsTable = lazy(() => import('@/features/admin/dashboard/components/TopNewsTable'));
const SiteTrafficChart = lazy(() => import('@/features/admin/dashboard/components/SiteTrafficChart'));
const UserRegistrationChart = lazy(() => import('@/features/admin/dashboard/components/UserRegistrationChart'));

export default function Dashboard({
    dashboard,
    topNews,
    recentActivities,
    activityLogUrl,
    userRegistrationData,
    siteTrafficData,
}: DashboardProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.overview')}>
            <Stack>
                <PageHeader
                    title={t('pageHeader.dashboardTitle')}
                    description={t('pageHeader.dashboardDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                    ]}
                />

                <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
                    <MetricCard
                        label={t("cards.totalNews")}
                        value={numberFormat.format(dashboard.totalNews)}
                        detail={`${numberFormat.format(dashboard.publishedNewsCount)} ${t("stats.published")} · ${numberFormat.format(dashboard.draftNewsCount)} ${t("stats.draft")}`}
                        color="blue"
                        icon="article"
                    />
                    <MetricCard
                        label={t("cards.totalNewsViews")}
                        value={numberFormat.format(dashboard.totalNewsViews)}
                        detail={`~${numberFormat.format(dashboard.averageViews)} ${t("cards.averagePerNews")}`}
                        color="cyan"
                        icon="eye"
                    />
                    <MetricCard
                        label={t("cards.totalComments")}
                        value={numberFormat.format(dashboard.totalComments)}
                        detail={`${numberFormat.format(dashboard.pendingCommentsCount)} ${t("stats.pending")} · ${numberFormat.format(dashboard.totalShares)} ${t("stats.shared")}`}
                        color="yellow"
                        icon="messageCircle"
                    />
                    <MetricCard
                        label={t("cards.totalNewsCategories")}
                        value={numberFormat.format(dashboard.totalCategories)}
                        detail={t("cards.categoriesManaged")}
                        color="gray"
                        icon="folder"
                    />
                    <MetricCard
                        label={t("cards.totalBuddhists")}
                        value={numberFormat.format(dashboard.totalBuddhists)}
                        detail={t("cards.listBuddhistTakeRefuge")}
                        color="blue"
                        icon="users"
                    />
                    <MetricCard
                        label={t("cards.totalMonastics")}
                        value={numberFormat.format(dashboard.totalMonastics)}
                        detail={t("cards.administeringMonastics")}
                        color="green"
                        icon="user"
                    />
                    <MetricCard
                        label={t("cards.totalEvents")}
                        value={`${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`}
                        detail={t("cards.eventsRetreats")}
                        color="yellow"
                        icon="calendarEvent"
                    />
                    <MetricCard
                        label={t("cards.totalSubscribers")}
                        value={numberFormat.format(dashboard.totalSubscribers)}
                        detail={t("cards.subscribersReceiveNotifications")}
                        color="cyan"
                        icon="mail"
                    />
                    <MetricCard
                        label={t("cards.totalMedia")}
                        value={numberFormat.format(dashboard.totalMedia)}
                        detail={t("cards.imagesVideosAudios")}
                        color="blue"
                        icon="photo"
                    />
                    <MetricCard
                        label={t("cards.totalVolunteerTeams")}
                        value={numberFormat.format(dashboard.totalVolunteerTeams)}
                        detail={t("cards.supportingVolunteers")}
                        color="red"
                        icon="heart"
                    />
                    <MetricCard
                        label={t("cards.totalPrayerRequests")}
                        value={numberFormat.format(dashboard.totalPrayerRequests)}
                        detail={t("cards.onlineRegistrationForm")}
                        color="yellow"
                        icon="flower"
                    />
                    <MetricCard
                        label={t("cards.totalMemorialTablets")}
                        value={numberFormat.format(dashboard.totalMemorialTablets)}
                        detail={t("cards.currentlyManagedMemorialTablets")}
                        color="gray"
                        icon="article"
                    />
                </SimpleGrid>

                <SiteTrafficChart data={siteTrafficData} />

                <UserRegistrationChart
                    chart={userRegistrationData.chart}
                    summary={userRegistrationData.summary}
                />

                <div className="grid gap-4 xl:grid-cols-2">
                    <MemberRatioCard
                        buddhists={dashboard.totalBuddhists}
                        monastics={dashboard.totalMonastics}
                        volunteers={dashboard.totalVolunteerTeams}
                        subscribers={dashboard.totalSubscribers}
                    />
                    <RecentActivityCard
                        items={recentActivities}
                        viewAllUrl={activityLogUrl}
                    />
                </div>

                <TopNewsTable items={topNews} />
            </Stack>
        </AdminLayout>
    );
}
