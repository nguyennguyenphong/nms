import { Grid, Paper, Text } from '@mantine/core';

import type { TempleWebAnnouncementIndexProps } from '../types';

interface TempleWebAnnouncementStatsProps {
    stats: TempleWebAnnouncementIndexProps['stats'];
}

export default function TempleWebAnnouncementStats({ stats }: TempleWebAnnouncementStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng thông báo
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã xuất bản
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.published ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đang ghim
                        </Text>
                        <Text size="xl" fw={700} c="orange" mt={4}>
                            {stats.pinned ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
