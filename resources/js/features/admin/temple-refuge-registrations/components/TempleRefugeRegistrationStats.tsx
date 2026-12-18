import { Grid, Paper, Text } from '@mantine/core';

import type { TempleRefugeRegistrationIndexProps } from '../types';

interface TempleRefugeRegistrationStatsProps {
    stats: TempleRefugeRegistrationIndexProps['stats'];
}

export default function TempleRefugeRegistrationStats({ stats }: TempleRefugeRegistrationStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng hồ sơ
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã quy y
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.completed ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Chờ duyệt
                        </Text>
                        <Text size="xl" fw={700} c="orange" mt={4}>
                            {stats.pending ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
