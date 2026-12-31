import { Avatar, Badge, Group, ScrollArea, Stack } from '@mantine/core';
import { Link } from '@inertiajs/react';

import type { ActivityItem } from '@/features/admin/dashboard/types';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { Icon } from '@/shared/ui/icons/Icon';
import { useTranslation } from "@/shared/i18n";
import AppTitle from '@/shared/ui/typography/AppTitle';
import { AppText } from '@/shared/ui/typography/AppText';

interface RecentActivityCardProps {
    items: ActivityItem[];
    viewAllUrl: string;
}

const activityColors: Record<string, string> = {
    'Hệ thống': 'gray',
    'Tin tức': 'blue',
    'Bình luận': 'yellow',
    'Sự kiện': 'green',
};

export default function RecentActivityCard({
    items,
    viewAllUrl,
}: RecentActivityCardProps) {
    const { t } = useTranslation();

    return (
        <SectionCard padding="xs">
            <Group justify="space-between" p="md" className="border-b border-slate-100">
                <div className="flex min-w-0 items-center gap-3">
                    <Avatar color="blue" variant="light" radius="md" size="md">
                        <Icon name="activity" size={18} />
                    </Avatar>
                    <div className="min-w-0">
                        <AppTitle order={4}>{t("dashboard.recentActivityTitle")}</AppTitle>
                        <AppText size="sm" c="dimmed" lineClamp={1}>
                            {t("dashboard.recentActivityDescription")}
                        </AppText>
                    </div>
                </div>
                <Link
                    className="shrink-0 text-sm font-medium text-blue-700 no-underline hover:underline"
                    href={viewAllUrl}
                >
                    {t("actions.viewAll")}
                </Link>
            </Group>

            <ScrollArea h={350} type="auto" offsetScrollbars className="p-3">
                {items.length > 0 ? (
                    <Stack gap="sm">
                        {items.slice(0, 15).map((item) => (
                            <Group
                                key={`${item.type}-${item.title}-${item.userName}-${item.timeAgo}-${item.href ?? ''}`}
                                align="flex-start"
                                wrap="nowrap"
                                gap="sm"
                                p="sm"
                                className="min-w-0 rounded-lg border border-slate-100 bg-slate-50"
                            >
                                <Avatar
                                    color={activityColors[item.type] ?? 'blue'}
                                    variant="light"
                                    radius="xl"
                                    size="sm"
                                >
                                    <Icon name="activity" size={15} />
                                </Avatar>
                                <Stack gap={4} className="min-w-0 flex-1">
                                    <Group justify="space-between" gap="xs" wrap="nowrap">
                                        <Badge
                                            color={activityColors[item.type] ?? 'blue'}
                                            variant="light"
                                            size="xs"
                                            radius="xl"
                                        >
                                            {item.type}
                                        </Badge>
                                        <AppText size="xs" c="dimmed" className="shrink-0">
                                            {item.timeAgo}
                                        </AppText>
                                    </Group>
                                    {item.href ? (
                                        <Link
                                            className="block truncate text-sm font-semibold text-slate-800 no-underline hover:text-blue-700"
                                            href={item.href}
                                            title={item.title}
                                        >
                                            {item.title}
                                        </Link>
                                    ) : (
                                        <AppText size="sm" fw={600} lineClamp={2}>
                                            {item.title}
                                        </AppText>
                                    )}
                                    <AppText size="xs" c="dimmed" lineClamp={1}>
                                        {item.userName}
                                    </AppText>
                                </Stack>
                            </Group>
                        ))}
                    </Stack>
                ) : (
                    <AppText size="sm" c="dimmed" ta="center" py="xl">
                        {t("dashboard.noRecentActivity")}
                    </AppText>
                )}
            </ScrollArea>
        </SectionCard>
    );
}
