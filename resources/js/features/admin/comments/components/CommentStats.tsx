import { Grid, Paper, Text } from '@mantine/core';

import type { CommentIndexProps } from '../types';

interface CommentStatsProps {
    stats: CommentIndexProps['stats'];
}

export default function CommentStats({ stats }: CommentStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng bình luận
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã duyệt
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.approved ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Spam
                        </Text>
                        <Text size="xl" fw={700} c="red" mt={4}>
                            {stats.spam ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
