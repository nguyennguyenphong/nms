import { router } from '@inertiajs/react';
import { Badge, Grid, Group, Stack, Text } from '@mantine/core';
import { useState } from 'react';

import type { UserSessionShowProps } from '@/features/admin/user-sessions/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

export default function UserSessionShow({ item, urls }: UserSessionShowProps) {
    const [confirmMode, setConfirmMode] = useState<'revoke' | 'delete' | null>(null);
    const [loading, setLoading] = useState(false);

    const handleConfirm = () => {
        if (confirmMode === 'revoke' && urls.revoke) {
            setLoading(true);
            router.post(urls.revoke, {}, {
                onFinish: () => {
                    setLoading(false);
                    setConfirmMode(null);
                },
            });
            return;
        }
        if (confirmMode === 'delete' && urls.delete) {
            setLoading(true);
            router.delete(urls.delete, {
                onFinish: () => {
                    setLoading(false);
                    setConfirmMode(null);
                },
            });
        }
    };

    return (
        <AdminLayout title="Chi tiết phiên đăng nhập">
            <Stack gap="md">
                <PageHeader
                    title={item.username ?? item.ip_address ?? `Phiên #${item.id}`}
                    description="Thông tin chi tiết phiên truy cập và trạng thái bảo mật."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý phiên đăng nhập', href: urls.index },
                        { label: item.username ?? `#${item.id}` },
                    ]}
                />

                <SectionCard title="Thông tin phiên truy cập">
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <Text size="xs" c="dimmed">Tài khoản</Text>
                            <Text fw={600}>{item.username ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <Text size="xs" c="dimmed">Email</Text>
                            <Text>{item.email ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <Text size="xs" c="dimmed">Địa chỉ IP</Text>
                            <Text fw={500}>{item.ip_address ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <Text size="xs" c="dimmed">Thiết bị</Text>
                            <Text>{item.device ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <Text size="xs" c="dimmed">User Agent</Text>
                            <Text size="sm" style={{ wordBreak: 'break-all' }}>{item.user_agent ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Trạng thái bảo mật</Text>
                            <Badge color={item.is_suspicious ? 'red' : 'green'} variant="light" mt={4}>
                                {item.is_suspicious ? 'Đáng ngờ' : 'Bình thường'}
                            </Badge>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Trạng thái phiên</Text>
                            <Badge color={item.is_active ? 'blue' : 'gray'} variant="light" mt={4}>
                                {item.is_active ? 'Đang hoạt động' : 'Đã thu hồi'}
                            </Badge>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Lý do đáng ngờ</Text>
                            <Text>{item.suspicious_reason ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Hoạt động cuối</Text>
                            <Text>{item.last_activity_at ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Hết hạn lúc</Text>
                            <Text>{item.expires_at ?? '-'}</Text>
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <Text size="xs" c="dimmed">Thu hồi lúc</Text>
                            <Text>{item.revoked_at ?? '-'}</Text>
                        </Grid.Col>
                    </Grid>
                </SectionCard>

                <Group justify="space-between">
                    <AppButton variant="default" onClick={() => router.visit(urls.index)}>
                        Quay lại danh sách
                    </AppButton>
                    <Group>
                        {item.is_active && urls.revoke && (
                            <AppButton
                                color="orange"
                                leftSection={<Icon name="shield" size={16} />}
                                onClick={() => setConfirmMode('revoke')}
                            >
                                Thu hồi & Đăng xuất bắt buộc
                            </AppButton>
                        )}
                        {urls.delete && (
                            <AppButton
                                color="red"
                                variant="light"
                                leftSection={<Icon name="trash" size={16} />}
                                onClick={() => setConfirmMode('delete')}
                            >
                                Xóa phiên
                            </AppButton>
                        )}
                    </Group>
                </Group>

                <ConfirmDialog
                    opened={confirmMode !== null}
                    title={confirmMode === 'revoke' ? 'Xác nhận thu hồi phiên' : 'Xác nhận xóa phiên'}
                    message={
                        confirmMode === 'revoke'
                            ? 'Phiên này sẽ bị đánh dấu đáng ngờ và tài khoản sẽ bị đăng xuất ngay lập tức.'
                            : 'Bạn có chắc muốn xóa vĩnh viễn bản ghi phiên này?'
                    }
                    confirmLabel={confirmMode === 'revoke' ? 'Thu hồi ngay' : 'Xóa'}
                    loading={loading}
                    onConfirm={handleConfirm}
                    onClose={() => setConfirmMode(null)}
                />
            </Stack>
        </AdminLayout>
    );
}
