import { Text } from '@mantine/core';
import { AppGrid, AppPaper } from '@/shared/ui';

import type { VolunteerTeamMemberIndexProps } from '@/features/admin/volunteer-team-members/types';

interface VolunteerTeamMemberStatsProps {
    stats: VolunteerTeamMemberIndexProps['stats'];
}

export default function VolunteerTeamMemberStats({ stats }: VolunteerTeamMemberStatsProps) {
    return (
        <AppGrid>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Tổng thành viên
                        </Text>
                        <Text size="xl" fw={700} c="blue" mt={4}>
                            {stats.total ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đang tham gia
                        </Text>
                        <Text size="xl" fw={700} c="green" mt={4}>
                            {stats.active ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, sm: 4 }}>
                    <AppPaper>
                        <Text size="xs" c="dimmed" fw={600} tt="uppercase">
                            Đã rời đội
                        </Text>
                        <Text size="xl" fw={700} c="gray" mt={4}>
                            {stats.inactive ?? 0}
                        </Text>
                    </AppPaper>
                </AppGrid.Col>
        </AppGrid>
    );
}
