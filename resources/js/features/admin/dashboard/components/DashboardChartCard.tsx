import {
    Badge,
    Group,
    Skeleton,
    Stack,
    ThemeIcon,
} from '@mantine/core';
import { type ReactNode, Suspense } from 'react';

import type { ChartPeriod } from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import type { IconName } from '@/shared/ui/icons/types';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

interface DashboardChartCardProps {
    icon: IconName;
    iconColor: string;
    title: string;
    description: string;
    badge?: string;
    badgeColor?: string;
    period: ChartPeriod;
    onPeriodChange: (period: ChartPeriod) => void;
    topSummary?: ReactNode;
    bottomSummary?: ReactNode;
    children: ReactNode;
}

const periods: Array<{ value: ChartPeriod; labelKey: string }> = [
    { value: '7d', labelKey: 'dashboard.last7Days' },
    { value: '30d', labelKey: 'dashboard.last30Days' },
    { value: '90d', labelKey: 'dashboard.last90Days' },
    { value: '1y', labelKey: 'dashboard.last1Year' },
];

export default function DashboardChartCard({
    icon,
    iconColor,
    title,
    description,
    badge,
    badgeColor = 'teal',
    period,
    onPeriodChange,
    topSummary,
    bottomSummary,
    children,
}: DashboardChartCardProps) {
    const { t } = useTranslation();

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
                    <ThemeIcon size={42} radius="md" color={iconColor} variant="light">
                        <Icon name={icon} size={21} />
                    </ThemeIcon>
                    <div className="min-w-0">
                        <Group gap="xs" align="center">
                            <AppTitle order={4}>{title}</AppTitle>
                            {badge ? (
                                <Badge size="xs" color={badgeColor} variant="dot">
                                    {badge}
                                </Badge>
                            ) : null}
                        </Group>
                        <AppText size="sm" c="dimmed">
                            {description}
                        </AppText>
                    </div>
                </div>

                <Group gap={4} role="group" aria-label={title}>
                    {periods.map((option) => (
                        <AppButton
                            key={option.value}
                            size="xs"
                            variant={period === option.value ? 'light' : 'subtle'}
                            aria-pressed={period === option.value}
                            onClick={() => onPeriodChange(option.value)}
                        >
                            {t(option.labelKey as never)}
                        </AppButton>
                    ))}
                </Group>
            </Group>

            {topSummary}

            <Stack gap="md" p="md">
                <div className="w-full min-w-0">
                    <Suspense fallback={<Skeleton h={280} radius="md" animate />}>
                        {children}
                    </Suspense>
                </div>
                {bottomSummary}
            </Stack>
        </SectionCard>
    );
}
