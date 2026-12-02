import { Group, Paper, Stack, Text, Title } from '@mantine/core';
import { IconEye } from '@tabler/icons-react';

import type { NewsItem } from '@/features/admin/dashboard/types';

interface PopularNewsCardProps {
    items: NewsItem[];
}

const numberFormat = new Intl.NumberFormat('vi-VN');

export default function PopularNewsCard({ items }: PopularNewsCardProps) {
    return (
        <Paper withBorder radius="lg" p="md" className="bg-white">
            <Stack gap="md">
                <div>
                    <Title order={4}>Tin được quan tâm</Title>
                    <Text size="sm" c="dimmed" mt={4}>Xếp theo lượt xem</Text>
                </div>

                {items.length > 0 ? items.slice(0, 5).map((item, index) => (
                    <Group key={item.id} align="flex-start" wrap="nowrap">
                        <Text size="sm" fw={700} c="dimmed" w={20}>{index + 1}</Text>
                        <Stack gap={3} className="min-w-0 flex-1">
                            <Text size="sm" fw={600} lineClamp={2}>{item.title}</Text>
                            <Text size="xs" c="dimmed">{item.category}</Text>
                        </Stack>
                        <Group gap={4} wrap="nowrap">
                            <IconEye size={14} />
                            <Text size="xs" className="tabular-nums">{numberFormat.format(item.views)}</Text>
                        </Group>
                    </Group>
                )) : (
                    <Text size="sm" c="dimmed" ta="center" py="md">
                        Chưa có dữ liệu lượt xem.
                    </Text>
                )}
            </Stack>
        </Paper>
    );
}
