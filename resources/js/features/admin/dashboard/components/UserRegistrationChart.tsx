import {
    Group,
    Skeleton,
    SimpleGrid,
    Stack,
    Text,
    ThemeIcon,
    Title,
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

const RegistrationLineChart = lazy(() => import('@/features/admin/dashboard/components/RegistrationLineChart'));

interface UserRegistrationChartProps {
    chart: Record<RegistrationPeriod, RegistrationPeriodData>;
    summary: RegistrationSummary;
}

const periods: Array<{ value: RegistrationPeriod; label: string }> = [
    { value: '7d', label: '7 ngày' },
    { value: '30d', label: '30 ngày' },
    { value: '90d', label: '90 ngày' },
    { value: '1y', label: '1 năm' },
];

const countFormat = new Intl.NumberFormat('vi-VN');
const averageFormat = new Intl.NumberFormat('vi-VN', {
    maximumFractionDigits: 1,
});

export default function UserRegistrationChart({
    chart,
    summary,
}: UserRegistrationChartProps) {
    const [period, setPeriod] = useState<RegistrationPeriod>('7d');
    const data = chart[period];
    const averageUnit = period === '1y' ? '/ tháng' : '/ ngày';

    return (
        <SectionCard>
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
                        <Title order={4}>Số tài khoản đăng ký mới</Title>
                        <Text size="sm" c="dimmed">
                            Theo dõi tăng trưởng tài khoản thành viên và hồ sơ Phật tử
                        </Text>
                    </div>
                </div>

                <Group gap={4} role="group" aria-label="Khoảng thời gian thống kê">
                    {periods.map((option) => (
                        <AppButton
                            key={option.value}
                            size="xs"
                            variant={period === option.value ? 'light' : 'subtle'}
                            aria-pressed={period === option.value}
                            onClick={() => setPeriod(option.value)}
                        >
                            {option.label}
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
                        <Text size="xs" c="dimmed">Tài khoản mới trong kỳ</Text>
                        <Text fw={700} c="blue">
                            {countFormat.format(data.total_users)}
                        </Text>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <Text size="xs" c="dimmed">Phật tử quy y trong kỳ</Text>
                        <Text fw={700} c="green">
                            {countFormat.format(data.total_buddhists)}
                        </Text>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <Text size="xs" c="dimmed">Đăng ký trung bình</Text>
                        <Text fw={700}>
                            {averageFormat.format(data.avg)} {averageUnit}
                        </Text>
                    </Stack>
                    <Stack gap={2} className="text-center">
                        <Text size="xs" c="dimmed">Tỷ lệ kích hoạt</Text>
                        <Text fw={700} c="cyan">
                            {averageFormat.format(summary.active_rate)}%
                        </Text>
                    </Stack>
                </SimpleGrid>
            </Stack>
        </SectionCard>
    );
}
