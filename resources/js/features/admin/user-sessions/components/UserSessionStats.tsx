import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { UserSessionIndexProps } from '@/features/admin/user-sessions/types';

interface UserSessionStatsProps {
    stats: UserSessionIndexProps['stats'];
}

export default function UserSessionStats({ stats }: UserSessionStatsProps) {
    return (
        <AppGrid>
            <AppGrid.Col span={{ base: 12, sm: 4 }}>
                <AppPaper>
                    <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                        Tổng phiên đăng nhập
                    </Text>
                    <Text size="xl" fw={700} c="blue" mt={4}>
                        {stats.total ?? 0}
                    </Text>
                </AppPaper>
            </AppGrid.Col>
            <AppGrid.Col span={{ base: 12, sm: 4 }}>
                <AppPaper>
                    <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                        Đang hoạt động
                    </Text>
                    <Text size="xl" fw={700} c="green" mt={4}>
                        {stats.active ?? 0}
                    </Text>
                </AppPaper>
            </AppGrid.Col>
            <AppGrid.Col span={{ base: 12, sm: 4 }}>
                <AppPaper>
                    <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                        Đáng ngờ / Bị khóa
                    </Text>
                    <Text size="xl" fw={700} c="red" mt={4}>
                        {stats.suspicious ?? 0}
                    </Text>
                </AppPaper>
            </AppGrid.Col>
        </AppGrid>
    );
}
