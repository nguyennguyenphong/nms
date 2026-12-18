import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { CommentIndexProps } from '@/features/admin/comments/types';

interface CommentStatsProps {
    stats: CommentIndexProps['stats'];
}

export default function CommentStats({ stats }: CommentStatsProps) {
    return (
        <AppGrid>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng bình luận
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã duyệt
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.approved ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Spam
                        </Text>
                        <Text size="xl" fw={700} c="red" mt={4}>
                            {stats.spam ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
        </AppGrid>
    );
}
