import { Badge, Group, SimpleGrid, Stack, Text, ThemeIcon, Title } from '@mantine/core';
import { IconChartDonut } from '@tabler/icons-react';

import SectionCard from '@/shared/ui/layout/SectionCard';

interface MemberRatioCardProps {
    buddhists: number;
    monastics: number;
    volunteers: number;
    subscribers: number;
}

const numberFormat = new Intl.NumberFormat('vi-VN');
const circumference = 2 * Math.PI * 76;

export default function MemberRatioCard({
    buddhists,
    monastics,
    volunteers,
    subscribers,
}: MemberRatioCardProps) {
    const segments = [
        { label: 'Phật tử quy y', count: buddhists, color: '#206bc4' },
        { label: 'Tăng chúng', count: monastics, color: '#2fb344' },
        { label: 'Tình nguyện viên', count: volunteers, color: '#f59f00' },
        { label: 'Độc giả nhận tin', count: subscribers, color: '#15aabf' },
    ];
    const total = segments.reduce((sum, segment) => sum + segment.count, 0);
    let offset = 0;
    const arcs = segments.map((segment) => {
        const length = total > 0 ? (segment.count / total) * circumference : 0;
        const arc = { ...segment, length, offset };
        offset += length;

        return arc;
    });

    return (
        <SectionCard>
            <Group justify="space-between" p="lg" className="border-b border-slate-100">
                <div className="flex min-w-0 items-center gap-3">
                    <ThemeIcon size={42} radius="md" color="green" variant="light">
                        <IconChartDonut size={21} />
                    </ThemeIcon>
                    <div className="min-w-0">
                        <Title order={4}>Cơ cấu thành viên & Tăng chúng</Title>
                        <Text size="sm" c="dimmed">
                            Tỷ lệ phân bổ các lực lượng Phật sự
                        </Text>
                    </div>
                </div>
                <Badge color="gray" variant="light" radius="xl">
                    {numberFormat.format(total)} tổng số
                </Badge>
            </Group>

            <Stack gap="lg" p="lg">
                <div className="flex justify-center">
                    <svg
                        aria-label="Biểu đồ cơ cấu thành viên"
                        className="h-56 w-56"
                        role="img"
                        viewBox="0 0 220 220"
                    >
                        <g transform="rotate(-90 110 110)">
                            <circle
                                cx="110"
                                cy="110"
                                r="76"
                                fill="none"
                                stroke="#f1f5f9"
                                strokeWidth="20"
                            />
                            {arcs.map((arc) => (
                                <circle
                                    key={arc.label}
                                    cx="110"
                                    cy="110"
                                    r="76"
                                    fill="none"
                                    stroke={arc.color}
                                    strokeDasharray={`${arc.length} ${circumference - arc.length}`}
                                    strokeDashoffset={-arc.offset}
                                    strokeWidth="20"
                                />
                            ))}
                        </g>
                        <text
                            x="110"
                            y="104"
                            fill="#64748b"
                            fontSize="12"
                            textAnchor="middle"
                        >
                            Tổng lực lượng
                        </text>
                        <text
                            x="110"
                            y="130"
                            fill="#0f172a"
                            fontSize="22"
                            fontWeight="700"
                            textAnchor="middle"
                        >
                            {numberFormat.format(total)}
                        </text>
                    </svg>
                </div>

                <SimpleGrid cols={{ base: 2, sm: 4 }} spacing="sm">
                    {segments.map((segment) => {
                        const percent = total > 0
                            ? (segment.count / total) * 100
                            : 0;

                        return (
                            <Stack key={segment.label} gap={3} className="text-center">
                                <Group justify="center" gap={6} wrap="nowrap">
                                    <span
                                        aria-hidden="true"
                                        className="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style={{ backgroundColor: segment.color }}
                                    />
                                    <Text size="xs" c="dimmed" lineClamp={1}>
                                        {segment.label}
                                    </Text>
                                </Group>
                                <Text size="sm" fw={700}>
                                    {numberFormat.format(segment.count)}
                                </Text>
                                <Text size="xs" c="dimmed">
                                    {percent.toLocaleString('vi-VN', {
                                        maximumFractionDigits: 1,
                                    })}%
                                </Text>
                            </Stack>
                        );
                    })}
                </SimpleGrid>
            </Stack>
        </SectionCard>
    );
}
