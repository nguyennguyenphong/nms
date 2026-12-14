import { SimpleGrid, Stack } from '@mantine/core';
import { lazy, useMemo, useState } from 'react';

import DashboardChartCard from '@/features/admin/dashboard/components/DashboardChartCard';
import type {
    ChartPeriod,
    SubscriberPeriodData,
    SubscriberSummary,
} from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import { AppText } from '@/shared/ui/typography/AppText';

const DashboardLineChart = lazy(
    () => import('@/features/admin/dashboard/components/DashboardLineChart'),
);

interface EmailSubscriberChartProps {
    chart: Record<ChartPeriod, SubscriberPeriodData>;
    summary: SubscriberSummary;
}

const countFormat = new Intl.NumberFormat('vi-VN');
const averageFormat = new Intl.NumberFormat('vi-VN', {
    maximumFractionDigits: 1,
});

export default function EmailSubscriberChart({
    chart,
    summary,
}: EmailSubscriberChartProps) {
    const { t } = useTranslation();
    const [period, setPeriod] = useState<ChartPeriod>('7d');
    const data = chart[period];
    const averageUnit =
        period === '1y' ? t('dashboard.perMonth') : t('dashboard.perDay');

    const chartData = useMemo(
        () =>
            data.categories.map((category, index) => ({
                category,
                subscribed: data.subscribed[index] ?? 0,
                unsubscribed: data.unsubscribed[index] ?? 0,
            })),
        [data],
    );

    const series = useMemo(
        () => [
            {
                name: 'subscribed',
                label: t('dashboard.subscriberLineChartSubscribed'),
                color: 'cyan.6',
            },
            {
                name: 'unsubscribed',
                label: t('dashboard.subscriberLineChartUnsubscribed'),
                color: 'red.5',
                strokeDasharray: '6 4',
            },
        ],
        [t],
    );

    const bottomSummary = (
        <SimpleGrid cols={{ base: 2, md: 4 }} spacing="sm">
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.subscriberNewInPeriod')}
                </AppText>
                <AppText fw={700} c="cyan">
                    {countFormat.format(data.total_subscribed)}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.subscriberUnsubscribedInPeriod')}
                </AppText>
                <AppText fw={700} c="red">
                    {countFormat.format(data.total_unsubscribed)}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.subscriberAverage')}
                </AppText>
                <AppText fw={700}>
                    {averageFormat.format(data.avg)} {averageUnit}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.subscriberActiveTotal')}
                </AppText>
                <AppText fw={700} c="teal">
                    {countFormat.format(summary.active)} / {countFormat.format(summary.total)}
                </AppText>
            </Stack>
        </SimpleGrid>
    );

    return (
        <DashboardChartCard
            icon="mail"
            iconColor="cyan"
            title={t('dashboard.emailSubscriberTitle')}
            description={t('dashboard.emailSubscriberDescription')}
            period={period}
            onPeriodChange={setPeriod}
            bottomSummary={bottomSummary}
        >
            <DashboardLineChart
                ariaLabel={t('dashboard.subscriberLineChartLabel')}
                data={chartData}
                series={series}
            />
        </DashboardChartCard>
    );
}
