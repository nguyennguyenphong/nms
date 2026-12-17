import { usePoll } from '@inertiajs/react';
import { SimpleGrid } from '@mantine/core';
import { lazy, useMemo, useState } from 'react';

import DashboardChartCard from '@/features/admin/dashboard/components/DashboardChartCard';
import type { ChartPeriod, SiteTrafficData } from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

const DashboardLineChart = lazy(
    () => import('@/features/admin/dashboard/components/DashboardLineChart'),
);

interface SiteTrafficChartProps {
    data: SiteTrafficData;
}

export default function SiteTrafficChart({ data }: SiteTrafficChartProps) {
    const { t } = useTranslation();
    const { formatNumber } = useSystemFormat();
    const [period, setPeriod] = useState<ChartPeriod>('7d');

    usePoll(10000, { only: ['siteTrafficData'] });

    const activeData = data.chart[period];
    const { summary } = data;

    const chartData = useMemo(
        () =>
            activeData.categories.map((category, index) => ({
                category,
                visitors: activeData.visitors[index] ?? 0,
                pageviews: activeData.pageviews[index] ?? 0,
            })),
        [activeData],
    );

    const series = useMemo(
        () => [
            {
                name: 'visitors',
                label: t('dashboard.trafficLineChartVisitors'),
                color: 'teal.6',
            },
            {
                name: 'pageviews',
                label: t('dashboard.trafficLineChartPageviews'),
                color: 'indigo.6',
                strokeDasharray: '6 4',
            },
        ],
        [t],
    );

    const topSummary = (
        <SimpleGrid cols={{ base: 2, sm: 4 }} spacing="sm" p="sm">
            <div className="rounded-lg bg-teal-50/70 p-3 dark:bg-teal-950/30">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.onlineNow')}
                </AppText>
                <AppTitle order={3} c="teal.7">
                    {formatNumber(summary.online_now)}
                </AppTitle>
            </div>
            <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.todayVisitors')}
                </AppText>
                <AppTitle order={3}>
                    {formatNumber(summary.today_visitors)}
                </AppTitle>
            </div>
            <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.todayPageviews')}
                </AppText>
                <AppTitle order={3}>
                    {formatNumber(summary.today_pageviews)}
                </AppTitle>
            </div>
            <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.totalPageviews')}
                </AppText>
                <AppTitle order={3}>
                    {formatNumber(activeData.total_pageviews)}
                </AppTitle>
            </div>
        </SimpleGrid>
    );

    return (
        <DashboardChartCard
            icon="activity"
            iconColor="teal"
            title={t('dashboard.siteTrafficTitle')}
            description={t('dashboard.siteTrafficDescription')}
            badge={t('dashboard.realtimeActive')}
            period={period}
            onPeriodChange={setPeriod}
            topSummary={topSummary}
        >
            <DashboardLineChart
                ariaLabel={t('dashboard.trafficLineChartLabel')}
                data={chartData}
                series={series}
            />
        </DashboardChartCard>
    );
}
