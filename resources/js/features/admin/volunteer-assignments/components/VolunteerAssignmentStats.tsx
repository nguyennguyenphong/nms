import { Grid, Paper, Text } from '@mantine/core';

import type { VolunteerAssignmentIndexProps } from '../types';

interface VolunteerAssignmentStatsProps {
    stats: VolunteerAssignmentIndexProps['stats'];
}

export default function VolunteerAssignmentStats({ stats }: VolunteerAssignmentStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng phân công
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Hoàn thành
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.completed ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Chờ / Đang làm
                        </Text>
                        <Text size="xl" fw={700} c="orange" mt={4}>
                            {stats.pending ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
