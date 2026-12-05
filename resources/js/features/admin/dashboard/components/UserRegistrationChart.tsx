import {
    Group,
    Skeleton,
    SimpleGrid,
    Stack,
    ThemeIcon,
} from '@mantine/core';
import { Icon } from '@/shared/ui/icons/Icon';
import { lazy, Suspense, useState } from 'react';

import type {
    RegistrationPeriod,
    RegistrationPeriodData,
    RegistrationSummary,
} from '@/features/admin/dashboard/types';
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppButton from '@/shared/ui/actions/AppButton';
import { useTranslation } from '@/shared/i18n';
import AppTitle from '@/shared/ui/typography/AppTitle';
import { AppText } from '@/shared/ui/typography/AppText';

const RegistrationLineChart = lazy(() => import('@/features/admin/dashboard/components/RegistrationLineChart'));

interface UserRegistrationChartProps {
    chart: Record<RegistrationPeriod, RegistrationPeriodData>;
    summary: RegistrationSummary;
}

const periods: Array<{ value: RegistrationPeriod; label: string }> = [
    { value: '7d', label: 'dashboard.last7Days' },
    { value: '30d', label: 'dashboard.last30Days' },
    { value: '90d', label: 'dashboard.last90Days' },
    { value: '1y', label: 'dashboard.last1Year' },
];

const countFormat = new Intl.NumberFormat('vi-VN');
const averageFormat = new Intl.NumberFormat('vi-VN', {
    maximumFractionDigits: 1,
});

export default function UserRegistrationChart({
    chart,
    summary,
}: UserRegistrationChartProps) {
    const { t } = useTranslation();
    const [period, setPeriod] = useState<RegistrationPeriod>('7d');
    const data = chart[period];
    const averageUnit = period === '1y'
    ? t('dashboard.perMonth')
    : t('dashboard.perDay');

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
                    <ThemeIcon size={42} radius="md" color="blue" variant="light">
                        <Icon name="users" size={21} />
                    </ThemeIcon>
                    <div className="min-w-0">
                        <AppTitle order={4}>{t('dashboard.userRegistrationTitle')}</AppTitle>
                        <AppText size="sm" c="dimmed">
                            {t('dashboard.userRegistrationDescription')}
                        </AppText>
                    </div>
                </div>

                <Group gap={4} role="group" aria-label={t('dashboard.userRegistrationTitle')}>
                    {periods.map((option) => (
                        <AppButton
                            key={option.value}
                            size="xs"
                            variant={period === option.value ? 'light' : 'subtle'}
                            aria-pressed={period === option.value}
                            onClick={() => setPeriod(option.value)}
                        >
                            {t(option.label)}
                        </AppButton>
                    ))}
                </Group>
            </Group>

            <Stack gap="md" p="md">
                <div className="w-full min-w-0">
                    <Suspense fallback={<Skeleton h={280} />}>
                        <RegistrationLineChart data={data} />
                    </Suspense>
                </div>

                <SimpleGrid cols={{ base: 2, md: 4 }} spacing="sm">
                    <Stack gap={2} className="text-center">
                        <AppText size="xs" c="dimmed">{t("dashboard.accountNewRegistration")}</AppText>
                        <AppText fw={700} c="blue">
                            {countFormat.format(data.total_users)}
                        </AppText>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <AppText size="xs" c="dimmed">{t("dashboard.accountNewBuddhists")}</AppText>
                        <AppText fw={700} c="green">
                            {countFormat.format(data.total_buddhists)}
                        </AppText>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <AppText size="xs" c="dimmed">{t("dashboard.accountAverageRegistration")}</AppText>
                        <AppText fw={700}>
                            {averageFormat.format(data.avg)} {averageUnit}
                        </AppText>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <AppText size="xs" c="dimmed">{t("dashboard.accountActiveRate")}</AppText>
                        <AppText fw={700} c="cyan">
                            {averageFormat.format(summary.active_rate)}%
                        </AppText>
                    </Stack>
                </SimpleGrid>
            </Stack>
        </SectionCard>
    );
}
