import { usePoll } from '@inertiajs/react';
import {
    Badge,
    Group,
    SimpleGrid,
    Skeleton,
    Stack,
    ThemeIcon,
} from '@mantine/core';
import { lazy, Suspense, useState } from 'react';

import type {
    SiteTrafficData,
    TrafficPeriod,
} from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

const TrafficLineChart = lazy(
    () => import('@/features/admin/dashboard/components/TrafficLineChart'),
);

interface SiteTrafficChartProps {
    data: SiteTrafficData;
}

const periods: Array<{ value: TrafficPeriod; label: string }> = [
    { value: '7d', label: 'dashboard.last7Days' },
    { value: '30d', label: 'dashboard.last30Days' },
    { value: '90d', label: 'dashboard.last90Days' },
    { value: '1y', label: 'dashboard.last1Year' },
];

const countFormat = new Intl.NumberFormat('vi-VN');

export default function SiteTrafficChart({ data }: SiteTrafficChartProps) {
    const { t } = useTranslation();
    const [period, setPeriod] = useState<TrafficPeriod>('7d');

    usePoll(10000, { only: ['siteTrafficData'] });

    const activeData = data.chart[period];
    const { summary } = data;

    return (
        <SectionCard padding="xs">
            <Group
                justify="space-between"
                align="center"
                gap="md"
                p="sm"
                className="border-b border-slate-100"
            >
                <div className="flex min-w-0 items-center gap-3">
                    <ThemeIcon size={42} radius="md" color="teal" variant="light">
                        <Icon name="activity" size={21} />
                    </ThemeIcon>
                    <div className="min-w-0">
                        <Group gap="xs" align="center">
                            <AppTitle order={4}>{t('dashboard.siteTrafficTitle')}</AppTitle>
                            <Badge
                                size="xs"
                                color="teal"
                                variant="dot"
                            >
                                {t('dashboard.realtimeActive')}
                            </Badge>
                        </Group>
                        <AppText size="sm" c="dimmed">
                            {t('dashboard.siteTrafficDescription')}
                        </AppText>
                    </div>
                </div>

                <Group gap={4} role="group" aria-label={t('dashboard.siteTrafficTitle')}>
                    {periods.map((option) => (
                        <AppButton
                            key={option.value}
                            size="xs"
                            variant={period === option.value ? 'light' : 'subtle'}
                            aria-pressed={period === option.value}
                            onClick={() => setPeriod(option.value)}
                        >
                            {t(option.label as never)}
                        </AppButton>
                    ))}
                </Group>
            </Group>

            <SimpleGrid cols={{ base: 2, sm: 4 }} spacing="sm" p="sm">
                <div className="rounded-lg bg-teal-50/70 p-3 dark:bg-teal-950/30">
                    <AppText size="xs" c="dimmed">
                        {t('dashboard.onlineNow')}
                    </AppText>
                    <AppTitle order={3} c="teal.7">
                        {countFormat.format(summary.online_now)}
                    </AppTitle>
                </div>
                <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                    <AppText size="xs" c="dimmed">
                        {t('dashboard.todayVisitors')}
                    </AppText>
                    <AppTitle order={3}>
                        {countFormat.format(summary.today_visitors)}
                    </AppTitle>
                </div>
                <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                    <AppText size="xs" c="dimmed">
                        {t('dashboard.todayPageviews')}
                    </AppText>
                    <AppTitle order={3}>
                        {countFormat.format(summary.today_pageviews)}
                    </AppTitle>
                </div>
                <div className="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                    <AppText size="xs" c="dimmed">
                        {t('dashboard.totalPageviews')}
                    </AppText>
                    <AppTitle order={3}>
                        {countFormat.format(activeData.total_pageviews)}
                    </AppTitle>
                </div>
            </SimpleGrid>

            <Stack p="sm">
                <Suspense fallback={<Skeleton height={280} radius="md" />}>
                    <TrafficLineChart data={activeData} />
                </Suspense>
            </Stack>
        </SectionCard>
    );
}
