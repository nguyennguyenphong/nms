import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { TempleTagIndexProps } from '@/features/admin/temple-tags/types';

interface TempleTagStatsProps {
    stats: TempleTagIndexProps['stats'];
}

export default function TempleTagStats({ stats }: TempleTagStatsProps) {
    return (
        <AppGrid>
                <AppGrid.Col span={{ base: 12, sm: 12 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng số thẻ
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
        </AppGrid>
    );
}
