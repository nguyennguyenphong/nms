import { Avatar, Badge, Group, ScrollArea, Stack, Text, Title } from '@mantine/core';
import { IconActivity } from '@tabler/icons-react';
import { Link } from '@inertiajs/react';

import type { ActivityItem } from '@/features/admin/dashboard/types';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { Icon } from '@/shared/ui/icons/Icon';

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
    return (
        <SectionCard>
            <Group justify="space-between" p="md" className="border-b border-slate-100">
                <div className="flex min-w-0 items-center gap-3">
                    <Avatar color="blue" variant="light" radius="md" size="md">
                        <Icon name="activity" size={18} />
                    </Avatar>
                    <div className="min-w-0">
                        <Title order={4}>Các hoạt động gần đây</Title>
                        <Text size="sm" c="dimmed" lineClamp={1}>
                            Nhật ký tác vụ biên tập, độc giả & hệ thống
                        </Text>
                    </div>
                </div>
                <Link
                    className="shrink-0 text-sm font-medium text-blue-700 no-underline hover:underline"
                    href={viewAllUrl}
                >
                    Xem tất cả
                </Link>
            </Group>

            <ScrollArea h={350} type="auto" offsetScrollbars className="p-3">
                {items.length > 0 ? (
                    <Stack gap="sm">
                        {items.slice(0, 15).map((item, index) => (
                            <Group
                                key={`${item.type}-${item.timeAgo}-${index}`}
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
                                    <IconActivity size={15} />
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
                                        <Text size="xs" c="dimmed" className="shrink-0">
                                            {item.timeAgo}
                                        </Text>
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
                                        <Text size="sm" fw={600} lineClamp={2}>
                                            {item.title}
                                        </Text>
                                    )}
                                    <Text size="xs" c="dimmed" lineClamp={1}>
                                        {item.userName}
                                    </Text>
                                </Stack>
                            </Group>
                        ))}
                    </Stack>
                ) : (
                    <Text size="sm" c="dimmed" ta="center" py="xl">
                        Chưa có ghi nhận hoạt động nào gần đây.
                    </Text>
                )}
            </ScrollArea>
        </SectionCard>
    );
}
