import { SimpleGrid, Stack } from '@mantine/core';
import { lazy, useMemo, useState } from 'react';

import DashboardChartCard from '@/features/admin/dashboard/components/DashboardChartCard';
import type {
    ChartPeriod,
    RegistrationPeriodData,
    RegistrationSummary,
} from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import { AppText } from '@/shared/ui/typography/AppText';

const DashboardLineChart = lazy(
    () => import('@/features/admin/dashboard/components/DashboardLineChart'),
);

interface UserRegistrationChartProps {
    chart: Record<ChartPeriod, RegistrationPeriodData>;
    summary: RegistrationSummary;
}

const countFormat = new Intl.NumberFormat('vi-VN');
const averageFormat = new Intl.NumberFormat('vi-VN', {
    maximumFractionDigits: 1,
});

export default function UserRegistrationChart({
    chart,
    summary,
}: UserRegistrationChartProps) {
    const { t } = useTranslation();
    const [period, setPeriod] = useState<ChartPeriod>('7d');
    const data = chart[period];
    const averageUnit =
        period === '1y' ? t('dashboard.perMonth') : t('dashboard.perDay');

    const chartData = useMemo(
        () =>
            data.categories.map((category, index) => ({
                category,
                users: data.users[index] ?? 0,
                buddhists: data.buddhists[index] ?? 0,
            })),
        [data],
    );

    const series = useMemo(
        () => [
            {
                name: 'users',
                label: t('dashboard.registrationLineChartUsers'),
                color: 'blue.6',
            },
            {
                name: 'buddhists',
                label: t('dashboard.registrationLineChartBuddhists'),
                color: 'green.6',
                strokeDasharray: '6 4',
            },
        ],
        [t],
    );

    const bottomSummary = (
        <SimpleGrid cols={{ base: 2, md: 4 }} spacing="sm">
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.accountNewRegistration')}
                </AppText>
                <AppText fw={700} c="blue">
                    {countFormat.format(data.total_users)}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.accountNewBuddhists')}
                </AppText>
                <AppText fw={700} c="green">
                    {countFormat.format(data.total_buddhists)}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.accountAverageRegistration')}
                </AppText>
                <AppText fw={700}>
                    {averageFormat.format(data.avg)} {averageUnit}
                </AppText>
            </Stack>
            <Stack gap={2} className="text-center">
                <AppText size="xs" c="dimmed">
                    {t('dashboard.accountActiveRate')}
                </AppText>
                <AppText fw={700} c="cyan">
                    {averageFormat.format(summary.active_rate)}%
                </AppText>
            </Stack>
        </SimpleGrid>
    );

    return (
        <DashboardChartCard
            icon="users"
            iconColor="blue"
            title={t('dashboard.userRegistrationTitle')}
            description={t('dashboard.userRegistrationDescription')}
            period={period}
            onPeriodChange={setPeriod}
            bottomSummary={bottomSummary}
        >
            <DashboardLineChart
                ariaLabel={t('dashboard.registrationLineChartLabel')}
                data={chartData}
                series={series}
            />
        </DashboardChartCard>
    );
}
