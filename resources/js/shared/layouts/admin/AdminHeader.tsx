import { router, usePage } from '@inertiajs/react';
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
import LanguageSwitcher from '@/shared/ui/navigation/LanguageSwitcher';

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
    const { locale, localeOptions, translations } = usePage<AdminSharedProps>().props;
    const username = admin.user?.username ?? translations.admin.common.administrator;
    const initials = username.slice(0, 2).toLocaleUpperCase(locale);

    return (
        <Group h="100%" px={{ base: 'sm', md: 'lg' }} justify="space-between" wrap="nowrap">
            <Group gap="md" wrap="nowrap">
                <Burger
                    opened={mobileOpened}
                    onClick={onToggleMobile}
                    hiddenFrom="md"
                    size="sm"
                    aria-label={translations.admin.header.open_navigation}
                />
                <div>
                    <Text fw={700} size="sm">NMS</Text>
                    <Text size="xs" c="dimmed" visibleFrom="sm">{title}</Text>
                </div>
            </Group>

            <Group gap="xs" wrap="nowrap">
                <LanguageSwitcher
                    locale={locale}
                    options={localeOptions}
                    switchUrl={admin.routes.localeSwitch}
                    label={translations.admin.header.language}
                />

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
                            {translations.admin.header.logout}
                        </Menu.Item>
                    </Menu.Dropdown>
                </Menu>
            </Group>
        </Group>
    );
}
