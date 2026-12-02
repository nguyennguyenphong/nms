import {
    Button,
    Group,
    Paper,
    SimpleGrid,
    Stack,
    Text,
    ThemeIcon,
    Title,
} from '@mantine/core';
import { IconUsers } from '@tabler/icons-react';
import { useState } from 'react';

import type {
    RegistrationPeriod,
    RegistrationPeriodData,
    RegistrationSummary,
} from '@/features/admin/dashboard/types';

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

const chartWidth = 900;
const chartHeight = 280;
const chartPadding = { top: 16, right: 20, bottom: 42, left: 44 };

function getPoints(values: number[], categoryCount: number, maxValue: number) {
    const plotWidth = chartWidth - chartPadding.left - chartPadding.right;
    const plotHeight = chartHeight - chartPadding.top - chartPadding.bottom;

    return values.slice(0, categoryCount).map((value, index) => {
        const x = categoryCount > 1
            ? chartPadding.left + (index * plotWidth) / (categoryCount - 1)
            : chartPadding.left + plotWidth / 2;
        const y = chartPadding.top + plotHeight - (value / maxValue) * plotHeight;

        return { x, y, value };
    });
}

function pointsToString(points: Array<{ x: number; y: number }>) {
    return points.map(({ x, y }) => `${x},${y}`).join(' ');
}

function RegistrationLines({ data }: { data: RegistrationPeriodData }) {
    const values = [...data.users, ...data.buddhists];
    const step = Math.max(1, Math.ceil(Math.max(0, ...values) / 4));
    const maxValue = step * 4;
    const plotHeight = chartHeight - chartPadding.top - chartPadding.bottom;
    const baseline = chartPadding.top + plotHeight;
    const users = getPoints(data.users, data.categories.length, maxValue);
    const buddhists = getPoints(data.buddhists, data.categories.length, maxValue);

    return (
        <svg
            aria-label="Biểu đồ số tài khoản và hồ sơ Phật tử đăng ký"
            className="h-64 w-full overflow-visible"
            role="img"
            viewBox={`0 0 ${chartWidth} ${chartHeight}`}
        >
            <defs>
                <linearGradient id="user-registration-area" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stopColor="#206bc4" stopOpacity="0.2" />
                    <stop offset="100%" stopColor="#206bc4" stopOpacity="0" />
                </linearGradient>
            </defs>

            {[0, 1, 2, 3, 4].map((tick) => {
                const y = chartPadding.top + (plotHeight * tick) / 4;
                const value = step * (4 - tick);

                return (
                    <g key={tick}>
                        <line
                            x1={chartPadding.left}
                            x2={chartWidth - chartPadding.right}
                            y1={y}
                            y2={y}
                            stroke="#e2e8f0"
                            strokeDasharray="4 5"
                        />
                        <text
                            x={chartPadding.left - 10}
                            y={y + 4}
                            fill="#64748b"
                            fontSize="11"
                            textAnchor="end"
                        >
                            {value}
                        </text>
                    </g>
                );
            })}

            {users.length > 1 && (
                <polygon
                    fill="url(#user-registration-area)"
                    points={`${chartPadding.left},${baseline} ${pointsToString(users)} ${users[users.length - 1]?.x},${baseline}`}
                />
            )}

            {users.length > 0 && (
                <polyline
                    fill="none"
                    points={pointsToString(users)}
                    stroke="#206bc4"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth="3"
                />
            )}

            {buddhists.length > 0 && (
                <polyline
                    fill="none"
                    points={pointsToString(buddhists)}
                    stroke="#2fb344"
                    strokeDasharray="6 4"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth="2.5"
                />
            )}

            {data.categories.map((category, index) => {
                const x = data.categories.length > 1
                    ? chartPadding.left +
                        (index * (chartWidth - chartPadding.left - chartPadding.right)) /
                            (data.categories.length - 1)
                    : chartWidth / 2;

                return (
                    <text
                        key={`${category}-${index}`}
                        x={x}
                        y={chartHeight - 12}
                        fill="#64748b"
                        fontSize="10"
                        textAnchor="middle"
                    >
                        {category}
                    </text>
                );
            })}

            {users.map((point, index) => (
                <circle
                    key={`user-${index}`}
                    cx={point.x}
                    cy={point.y}
                    r="3.5"
                    fill="#206bc4"
                >
                    <title>{`Tài khoản người dùng: ${point.value}`}</title>
                </circle>
            ))}

            {buddhists.map((point, index) => (
                <circle
                    key={`buddhist-${index}`}
                    cx={point.x}
                    cy={point.y}
                    r="3.5"
                    fill="#2fb344"
                >
                    <title>{`Hồ sơ Phật tử: ${point.value}`}</title>
                </circle>
            ))}
        </svg>
    );
}

export default function UserRegistrationChart({
    chart,
    summary,
}: UserRegistrationChartProps) {
    const [period, setPeriod] = useState<RegistrationPeriod>('7d');
    const data = chart[period];
    const averageUnit = period === '1y' ? '/ tháng' : '/ ngày';

    return (
        <Paper withBorder radius="lg" className="overflow-hidden bg-white">
            <Group
                justify="space-between"
                align="center"
                gap="md"
                p="lg"
                className="border-b border-slate-100"
            >
                <div className="flex min-w-0 items-center gap-3">
                    <ThemeIcon size={42} radius="md" color="blue" variant="light">
                        <IconUsers size={21} />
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
                        <Button
                            key={option.value}
                            size="xs"
                            variant={period === option.value ? 'light' : 'subtle'}
                            aria-pressed={period === option.value}
                            onClick={() => setPeriod(option.value)}
                        >
                            {option.label}
                        </Button>
                    ))}
                </Group>
            </Group>

            <Stack gap="md" p="lg">
                <div className="min-w-0 overflow-x-auto">
                    <RegistrationLines data={data} />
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
        </Paper>
    );
}
