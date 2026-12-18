import { Grid, Paper, Text } from '@mantine/core';

import type { TempleTagIndexProps } from '../types';

interface TempleTagStatsProps {
    stats: TempleTagIndexProps['stats'];
}

export default function TempleTagStats({ stats }: TempleTagStatsProps) {
    return (
        <Grid>
                <Grid.Col span={{ base: 12, sm: 12 }}>
                    <Paper withBorder radius="md" p="md">
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng số thẻ
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </Paper>
                </Grid.Col>
        </Grid>
    );
}
