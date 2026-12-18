import { Grid, Paper, Text } from '@mantine/core';

import type { VolunteerTeamIndexProps } from '../types';

interface VolunteerTeamStatsProps {
    stats: VolunteerTeamIndexProps['stats'];
}

export default function VolunteerTeamStats({ stats }: VolunteerTeamStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng số đội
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
                            Tạm ngưng
                        </Text>
                        <Text size="xl" fw={700} c="gray" mt={4}>
                            {stats.inactive ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
