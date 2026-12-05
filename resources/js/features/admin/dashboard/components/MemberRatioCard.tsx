
import { DonutChart } from '@mantine/charts';
import {
    Badge,
    Group,
    SimpleGrid,
    Stack,
    ThemeIcon,
} from '@mantine/core';
import { IconChartDonut } from '@tabler/icons-react';
import { useTranslation } from "@/shared/i18n";
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppTitle from '@/shared/ui/typography/AppTitle';
import AppText from '@/shared/ui/typography/AppText';

interface MemberRatioCardProps {
    buddhists: number;
    monastics: number;
    volunteers: number;
    subscribers: number;
}

const numberFormat = new Intl.NumberFormat('vi-VN');

const percentFormat = new Intl.NumberFormat('vi-VN', {
    maximumFractionDigits: 1,
});

export default function MemberRatioCard({
    buddhists,
    monastics,
    volunteers,
    subscribers,
}: MemberRatioCardProps) {
    const { t } = useTranslation();
    const segments = [
        {
            label: t("dashboard.buddhists"),
            count: buddhists,
            color: '#206bc4',
        },
        {
            label: t("dashboard.monastics"),
            count: monastics,
            color: '#2fb344',
        },
        {
            label: t("dashboard.volunteers"),
            count: volunteers,
            color: '#f59f00',
        },
        {
            label: t("dashboard.subscribers"),
            count: subscribers,
            color: '#15aabf',
        },
    ];

    const total = segments.reduce(
        (sum, segment) => sum + segment.count,
        0,
    );

    const chartData = total > 0
        ? segments
            .filter((segment) => segment.count > 0)
            .map((segment) => ({
                name: segment.label,
                value: segment.count,
                color: segment.color,
            }))
        : [
            {
                name: t("dashboard.noData"),
                value: 1,
                color: 'gray.2',
            },
        ];

    return (
        <SectionCard padding="xs">
            <Group
                justify="space-between"
                align="center"
                gap="md"
                p="md"
                className="border-b border-slate-100"
            >
                <div className="flex min-w-0 items-center gap-3">
                    <ThemeIcon
                        size={42}
                        radius="md"
                        color="green"
                        variant="light"
                    >
                        <IconChartDonut size={21} />
                    </ThemeIcon>

                    <div className="min-w-0">
                        <AppTitle order={4}>
                            {t("dashboard.memberRatioTitle")}
                        </AppTitle>

                        <AppText size="sm" c="dimmed">
                            {t("dashboard.memberRatioDescription")}
                        </AppText>
                    </div>
                </div>

                <Badge color="gray" variant="light" radius="xl">
                    {numberFormat.format(total)} {t("dashboard.members")}
                </Badge>
            </Group>

            <Stack gap="md" p="md">
                <DonutChart
                    data={chartData}
                    size={220}
                    thickness={20}
                    paddingAngle={2}
                    chartLabel={numberFormat.format(total)}
                    withTooltip={total > 0}
                    tooltipDataSource="segment"
                    mx="auto"
                />

                <SimpleGrid cols={{ base: 2, sm: 4 }} spacing="sm">
                    {segments.map((segment) => {
                        const percent = total > 0
                            ? (segment.count / total) * 100
                            : 0;

                        return (
                            <Stack
                                key={segment.label}
                                gap={3}
                                className="text-center"
                            >
                                <Group
                                    justify="center"
                                    gap={6}
                                    wrap="nowrap"
                                >
                                    <span
                                        aria-hidden="true"
                                        className="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style={{
                                            backgroundColor: segment.color,
                                        }}
                                    />

                                    <AppText
                                        size="xs"
                                        c="dimmed"
                                        lineClamp={1}
                                    >
                                        {segment.label}
                                    </AppText>
                                </Group>

                                <AppText size="sm" fw={700}>
                                    {numberFormat.format(segment.count)}
                                </AppText>

                                <AppText size="xs" c="dimmed">
                                    {percentFormat.format(percent)}%
                                </AppText>
                            </Stack>
                        );
                    })}
                </SimpleGrid>
            </Stack>
        </SectionCard>
    );
}
