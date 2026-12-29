import { Deferred } from '@inertiajs/react';
import { SimpleGrid, Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense, useMemo } from 'react';

import MetricCard from '@/features/admin/dashboard/components/MetricCard';
import type { DashboardProps } from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import type { IconName } from '@/shared/ui/icons/types';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import LazySection from '@/shared/ui/feedback/LazySection';

const MemberRatioCard = lazy(
    () => import('@/features/admin/dashboard/components/MemberRatioCard'),
);
const RecentActivityCard = lazy(
    () => import('@/features/admin/dashboard/components/RecentActivityCard'),
);
const TopNewsTable = lazy(
    () => import('@/features/admin/dashboard/components/TopNewsTable'),
);
const SiteTrafficChart = lazy(
    () => import('@/features/admin/dashboard/components/SiteTrafficChart'),
);
const UserRegistrationChart = lazy(
    () => import('@/features/admin/dashboard/components/UserRegistrationChart'),
);
const EmailSubscriberChart = lazy(
    () => import('@/features/admin/dashboard/components/EmailSubscriberChart'),
);

interface MetricCardItem {
    key: string;
    label: string;
    value: string;
    detail: string;
    color: string;
    icon: IconName;
}

export default function Dashboard({
    dashboard,
    topNews,
    recentActivities,
    activityLogUrl,
    userRegistrationData,
    emailSubscriberData,
    siteTrafficData,
}: DashboardProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    const metricCards = useMemo<MetricCardItem[]>(
        () => [
            {
                key: 'news',
                label: t('cards.totalNews'),
                value: numberFormat.format(dashboard.totalNews),
                detail: `${numberFormat.format(dashboard.publishedNewsCount)} ${t('stats.published')} · ${numberFormat.format(dashboard.draftNewsCount)} ${t('stats.draft')}`,
                color: 'blue',
                icon: 'article',
            },
            {
                key: 'views',
                label: t('cards.totalNewsViews'),
                value: numberFormat.format(dashboard.totalNewsViews),
                detail: `~${numberFormat.format(dashboard.averageViews)} ${t('cards.averagePerNews')}`,
                color: 'cyan',
                icon: 'eye',
            },
            {
                key: 'comments',
                label: t('cards.totalComments'),
                value: numberFormat.format(dashboard.totalComments),
                detail: `${numberFormat.format(dashboard.pendingCommentsCount)} ${t('stats.pending')} · ${numberFormat.format(dashboard.totalShares)} ${t('stats.shared')}`,
                color: 'yellow',
                icon: 'messageCircle',
            },
            {
                key: 'categories',
                label: t('cards.totalNewsCategories'),
                value: numberFormat.format(dashboard.totalCategories),
                detail: t('cards.categoriesManaged'),
                color: 'gray',
                icon: 'folder',
            },
            {
                key: 'buddhists',
                label: t('cards.totalBuddhists'),
                value: numberFormat.format(dashboard.totalBuddhists),
                detail: t('cards.listBuddhistTakeRefuge'),
                color: 'blue',
                icon: 'users',
            },
            {
                key: 'monastics',
                label: t('cards.totalMonastics'),
                value: numberFormat.format(dashboard.totalMonastics),
                detail: t('cards.administeringMonastics'),
                color: 'green',
                icon: 'user',
            },
            {
                key: 'events',
                label: t('cards.totalEvents'),
                value: `${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`,
                detail: t('cards.eventsRetreats'),
                color: 'yellow',
                icon: 'calendarEvent',
            },
            {
                key: 'subscribers',
                label: t('cards.totalSubscribers'),
                value: numberFormat.format(dashboard.totalSubscribers),
                detail: t('cards.subscribersReceiveNotifications'),
                color: 'cyan',
                icon: 'mail',
            },
            {
                key: 'media',
                label: t('cards.totalMedia'),
                value: numberFormat.format(dashboard.totalMedia),
                detail: t('cards.imagesVideosAudios'),
                color: 'blue',
                icon: 'photo',
            },
            {
                key: 'volunteers',
                label: t('cards.totalVolunteerTeams'),
                value: numberFormat.format(dashboard.totalVolunteerTeams),
                detail: t('cards.supportingVolunteers'),
                color: 'red',
                icon: 'heart',
            },
            {
                key: 'prayers',
                label: t('cards.totalPrayerRequests'),
                value: numberFormat.format(dashboard.totalPrayerRequests),
                detail: t('cards.onlineRegistrationForm'),
                color: 'yellow',
                icon: 'flower',
            },
            {
                key: 'tablets',
                label: t('cards.totalMemorialTablets'),
                value: numberFormat.format(dashboard.totalMemorialTablets),
                detail: t('cards.currentlyManagedMemorialTablets'),
                color: 'gray',
                icon: 'article',
            },
        ],
        [dashboard, numberFormat, t],
    );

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
                    {metricCards.map((card) => (
                        <LazySection height={104} key={card.key}>
                            <MetricCard
                                key={card.key}
                                label={card.label}
                                value={card.value}
                                detail={card.detail}
                                color={card.color}
                                icon={card.icon}
                            />
                        </LazySection>
                    ))}
                </SimpleGrid>

                <Deferred
                    data="siteTrafficData"
                    fallback={<Skeleton h={430} radius="md" animate />}
                >
                    <Suspense fallback={<Skeleton h={430} radius="md" animate />}>
                        {siteTrafficData ? (
                            <SiteTrafficChart data={siteTrafficData} />
                        ) : null}
                    </Suspense>
                </Deferred>

                <Deferred
                    data="userRegistrationData"
                    fallback={<Skeleton h={410} radius="md" animate />}
                >
                    <Suspense fallback={<Skeleton h={410} radius="md" animate />}>
                        {userRegistrationData ? (
                            <UserRegistrationChart
                                chart={userRegistrationData.chart}
                                summary={userRegistrationData.summary}
                            />
                        ) : null}
                    </Suspense>
                </Deferred>

                <Deferred
                    data="emailSubscriberData"
                    fallback={<Skeleton h={410} radius="md" animate />}
                >
                    <Suspense fallback={<Skeleton h={410} radius="md" animate />}>
                        {emailSubscriberData ? (
                            <EmailSubscriberChart
                                chart={emailSubscriberData.chart}
                                summary={emailSubscriberData.summary}
                            />
                        ) : null}
                    </Suspense>
                </Deferred>

                <div className="grid gap-4 xl:grid-cols-2">
                    <Suspense fallback={<Skeleton h={380} radius="md" animate />}>
                        <MemberRatioCard
                            buddhists={dashboard.totalBuddhists}
                            monastics={dashboard.totalMonastics}
                            volunteers={dashboard.totalVolunteerTeams}
                            subscribers={dashboard.totalSubscribers}
                        />
                    </Suspense>

                    <Deferred
                        data="recentActivities"
                        fallback={<Skeleton h={380} radius="md" animate />}
                    >
                        <Suspense fallback={<Skeleton h={380} radius="md" animate />}>
                            {recentActivities ? (
                                <RecentActivityCard
                                    items={recentActivities}
                                    viewAllUrl={activityLogUrl}
                                />
                            ) : null}
                        </Suspense>
                    </Deferred>
                </div>

                <Deferred
                    data="topNews"
                    fallback={<Skeleton h={360} radius="md" animate />}
                >
                    <Suspense fallback={<Skeleton h={360} radius="md" animate />}>
                        {topNews ? <TopNewsTable items={topNews} /> : null}
                    </Suspense>
                </Deferred>
            </Stack>
        </AdminLayout>
    );
}
