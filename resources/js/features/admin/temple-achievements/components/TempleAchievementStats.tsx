import { Grid, Paper, Text } from '@mantine/core';

import type { TempleAchievementIndexProps } from '../types';

interface TempleAchievementStatsProps {
    stats: TempleAchievementIndexProps['stats'];
}

export default function TempleAchievementStats({ stats }: TempleAchievementStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng số thành tựu
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đang hoạt động
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.active ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tạm ẩn
                        </Text>
                        <Text size="xl" fw={700} c="gray" mt={4}>
                            {stats.inactive ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
