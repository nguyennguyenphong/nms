import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { TempleRefugeRegistrationIndexProps } from '@/features/admin/temple-refuge-registrations/types';

interface TempleRefugeRegistrationStatsProps {
    stats: TempleRefugeRegistrationIndexProps['stats'];
}

export default function TempleRefugeRegistrationStats({ stats }: TempleRefugeRegistrationStatsProps) {
    return (
        <AppGrid>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng hồ sơ
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã quy y
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.completed ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Chờ duyệt
                        </Text>
                        <Text size="xl" fw={700} c="orange" mt={4}>
                            {stats.pending ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
        </AppGrid>
    );
}
