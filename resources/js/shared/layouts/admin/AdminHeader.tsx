import { router } from '@inertiajs/react';
import {
    Avatar,
    Burger,
    Group,
    Menu,
    Text,
    UnstyledButton,
} from '@mantine/core';
import { IconChevronDown, IconLogout } from '@tabler/icons-react';

import type { AdminSharedProps } from '@/shared/types/admin';

interface AdminHeaderProps {
    admin: AdminSharedProps['admin'];
    title: string;
    mobileOpened: boolean;
    onToggleMobile: () => void;
}

export default function AdminHeader({
    admin,
    title,
    mobileOpened,
    onToggleMobile,
}: AdminHeaderProps) {
    const username = admin.user?.username ?? 'Quản trị viên';
    const initials = username.slice(0, 2).toLocaleUpperCase('vi-VN');

    return (
        <Group h="100%" px={{ base: 'sm', md: 'lg' }} justify="space-between" wrap="nowrap">
            <Group gap="md" wrap="nowrap">
                <Burger
                    opened={mobileOpened}
                    onClick={onToggleMobile}
                    hiddenFrom="md"
                    size="sm"
                    aria-label="Mở menu điều hướng"
                />
                <div>
                    <Text fw={700} size="sm">NMS</Text>
                    <Text size="xs" c="dimmed" visibleFrom="sm">{title}</Text>
                </div>
            </Group>

            <Group gap="xs" wrap="nowrap">
                <Menu position="bottom-end" shadow="md" width={220}>
                    <Menu.Target>
                        <UnstyledButton>
                            <Group gap="xs" wrap="nowrap">
                                <Avatar color="blue" radius="xl" size={34}>
                                    {initials}
                                </Avatar>
                                <Text size="sm" fw={600} visibleFrom="sm">
                                    {username}
                                </Text>
                                <IconChevronDown size={14} />
                            </Group>
                        </UnstyledButton>
                    </Menu.Target>

                    <Menu.Dropdown>
                        {admin.user?.email && (
                            <Menu.Label>{admin.user.email}</Menu.Label>
                        )}
                        <Menu.Item
                            color="red"
                            leftSection={<IconLogout size={16} />}
                            onClick={() => router.post(admin.routes.logout)}
                        >
                            Đăng xuất
                        </Menu.Item>
                    </Menu.Dropdown>
                </Menu>
            </Group>
        </Group>
    );
}
