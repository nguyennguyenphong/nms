import { Avatar, Group, Paper, Stack, Text, Title } from '@mantine/core';
import { IconActivity } from '@tabler/icons-react';

interface ActivityItem {
    type: string;
    title: string;
    userName: string;
    timeAgo: string;
}

interface RecentActivityCardProps {
    items: ActivityItem[];
}

export default function RecentActivityCard({ items }: RecentActivityCardProps) {
    return (
        <Paper withBorder radius="lg" p="lg" className="bg-white">
            <Stack gap="md">
                <div>
                    <Title order={4}>Hoạt động gần đây</Title>
                    <Text size="sm" c="dimmed" mt={4}>Các cập nhật mới nhất trong hệ thống</Text>
                </div>

                {items.length > 0 ? items.slice(0, 6).map((item, index) => (
                    <Group key={`${item.type}-${item.timeAgo}-${index}`} align="flex-start" wrap="nowrap">
                        <Avatar color="blue" variant="light" radius="xl" size="sm">
                            <IconActivity size={15} />
                        </Avatar>
                        <Stack gap={2} className="min-w-0 flex-1">
                            <Text size="sm" lineClamp={2}>{item.title}</Text>
                            <Text size="xs" c="dimmed">
                                {item.userName} · {item.timeAgo}
                            </Text>
                        </Stack>
                    </Group>
                )) : (
                    <Text size="sm" c="dimmed" ta="center" py="md">
                        Chưa có hoạt động nào.
                    </Text>
                )}
            </Stack>
        </Paper>
    );
}
