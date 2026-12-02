import SectionCard from '@/shared/ui/layout/SectionCard';
import { Progress, Stack, Text, Title } from '@mantine/core';

interface RegistrationSummary {
    total_users: number;
    this_week: number;
    this_month: number;
    active_rate: number;
    verified_rate: number;
}

interface RegistrationSummaryCardProps {
    summary: RegistrationSummary;
}

export default function RegistrationSummaryCard({ summary }: RegistrationSummaryCardProps) {
    return (
        <SectionCard>
            <Stack gap="md">
                <div>
                    <Title order={4}>Tài khoản cộng đồng</Title>
                    <Text size="sm" c="dimmed" mt={4}>
                        {summary.total_users.toLocaleString('vi-VN')} tài khoản đã đăng ký
                    </Text>
                </div>

                <div className="flex items-center justify-between gap-3">
                    <Text size="sm" c="dimmed">Đăng ký tuần này</Text>
                    <Text size="sm" fw={700}>{summary.this_week.toLocaleString('vi-VN')}</Text>
                </div>
                <div className="flex items-center justify-between gap-3">
                    <Text size="sm" c="dimmed">Đăng ký tháng này</Text>
                    <Text size="sm" fw={700}>{summary.this_month.toLocaleString('vi-VN')}</Text>
                </div>

                <Stack gap={5}>
                    <div className="flex justify-between gap-3">
                        <Text size="xs" c="dimmed">Tài khoản hoạt động</Text>
                        <Text size="xs" fw={600}>{summary.active_rate}%</Text>
                    </div>
                    <Progress value={summary.active_rate} color="teal" size="sm" radius="xl" />
                </Stack>

                <Stack gap={5}>
                    <div className="flex justify-between gap-3">
                        <Text size="xs" c="dimmed">Đã xác thực email</Text>
                        <Text size="xs" fw={600}>{summary.verified_rate}%</Text>
                    </div>
                    <Progress value={summary.verified_rate} color="blue" size="sm" radius="xl" />
                </Stack>
            </Stack>
        </SectionCard>
    );
}
