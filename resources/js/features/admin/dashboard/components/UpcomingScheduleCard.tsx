import { Badge, Group, Paper, Stack, Text, Title } from '@mantine/core';
import { IconCalendarEvent } from '@tabler/icons-react';

interface ScheduleItem {
    id: string;
    title: string;
    start: string;
}

interface UpcomingScheduleCardProps {
    items: ScheduleItem[];
}

function formatDate(value: string) {
    const date = new Date(value);

    return Number.isNaN(date.getTime())
        ? value
        : date.toLocaleString('vi-VN', { dateStyle: 'medium', timeStyle: 'short' });
}

export default function UpcomingScheduleCard({ items }: UpcomingScheduleCardProps) {
    return (
        <Paper withBorder radius="lg" p="lg" className="bg-white">
            <Stack gap="md">
                <div>
                    <Title order={4}>Lịch hoạt động</Title>
                    <Text size="sm" c="dimmed" mt={4}>Sự kiện và khóa tu đã lên lịch</Text>
                </div>

                {items.length > 0 ? items.slice(0, 5).map((item) => (
                    <Group key={item.id} align="flex-start" wrap="nowrap">
                        <IconCalendarEvent size={18} className="mt-1 shrink-0 text-blue-600" />
                        <Stack gap={4} className="min-w-0 flex-1">
                            <Text size="sm" fw={600} lineClamp={2}>{item.title}</Text>
                            <Badge variant="light" color="gray" w="fit-content">
                                {formatDate(item.start)}
                            </Badge>
                        </Stack>
                    </Group>
                )) : (
                    <Text size="sm" c="dimmed" ta="center" py="md">
                        Chưa có sự kiện hoặc khóa tu.
                    </Text>
                )}
            </Stack>
        </Paper>
    );
}
