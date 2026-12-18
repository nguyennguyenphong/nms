import { Grid, Paper, Text } from '@mantine/core';

import type { VolunteerTeamMemberIndexProps } from '../types';

interface VolunteerTeamMemberStatsProps {
    stats: VolunteerTeamMemberIndexProps['stats'];
}

export default function VolunteerTeamMemberStats({ stats }: VolunteerTeamMemberStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng thành viên
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đang tham gia
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.active ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã rời đội
                        </Text>
                        <Text size="xl" fw={700} c="gray" mt={4}>
                            {stats.inactive ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
