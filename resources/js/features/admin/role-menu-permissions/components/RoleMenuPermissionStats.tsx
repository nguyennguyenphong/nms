import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { RoleMenuPermissionIndexProps } from '@/features/admin/role-menu-permissions/types';

interface RoleMenuPermissionStatsProps {
    stats: RoleMenuPermissionIndexProps['stats'];
}

export default function RoleMenuPermissionStats({ stats }: RoleMenuPermissionStatsProps) {
    return (
        <AppGrid>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng phân quyền
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đang áp dụng
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.active ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tạm tắt
                        </Text>
                        <Text size="xl" fw={700} c="gray" mt={4}>
                            {stats.inactive ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
        </AppGrid>
    );
}
