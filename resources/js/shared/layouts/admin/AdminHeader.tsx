import { router, usePage } from '@inertiajs/react';
import {
    Avatar,
    Burger,
    Group,
    Menu,
    Text,
    ActionIcon,
    Tooltip,
    Modal,
} from '@mantine/core';
import { useDisclosure } from '@mantine/hooks';
import { IconChevronDown, IconLogout, IconSettings, IconSunMoon, IconShieldCheck, IconSearch, IconMaximize } from '@tabler/icons-react';

import type { AdminSharedProps } from '@/shared/types/admin';
import LanguageSwitcher from '@/shared/ui/navigation/LanguageSwitcher';
import TextField from '@/shared/ui/forms/TextField';
import AppButton from '@/shared/ui/actions/AppButton';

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
    const [opened, { open, close }] = useDisclosure(false);

    return (
        <>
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
                <TextField
                    leftSection={<IconSearch size={16}  />}
                    placeholder={translations.admin.header.search}
                    type='search'
                />

                <LanguageSwitcher
                    locale={locale}
                    options={localeOptions}
                    switchUrl={admin.routes.localeSwitch}
                    label={translations.admin.header.language}
                />

                <Tooltip label="Toggle Fullscreen" position="bottom" withArrow>
                    <ActionIcon variant="default" aria-label="Toggle Fullscreen" size="lg">
                        <IconMaximize />
                    </ActionIcon>
                </Tooltip>

                <Menu position="bottom-end" width={200} trigger="hover" withinPortal>
                    <Menu.Target>
                        <AppButton variant="default" p={6}>
                            <Group gap="xs" wrap="nowrap">
                                <Avatar color="blue" radius="xl" size={34}>
                                    {initials}
                                </Avatar>
                                <Text size="sm" fw={600} visibleFrom="sm">
                                    {username}
                                </Text>
                                <IconChevronDown size={14} />
                            </Group>
                        </AppButton>
                    </Menu.Target>

                    <Menu.Dropdown>
                        {admin.user?.email && (
                            <Menu.Label>{admin.user.username}</Menu.Label>
                        )}
                        <Menu.Item
                            leftSection={<IconSettings size={16} />}
                            onClick={() => router.post(admin.routes.settings)}
                        >
                            {translations.admin.header.settings}
                        </Menu.Item>
                        <Menu.Item
                            leftSection={<IconSunMoon size={16} />}
                            onClick={() => router.post(admin.routes.appearance)}
                        >
                            {translations.admin.header.appearance}
                        </Menu.Item>
                        <Menu.Item
                            leftSection={<IconShieldCheck size={16} />}
                            onClick={() => router.post(admin.routes.security)}
                        >
                            {translations.admin.header.security}
                        </Menu.Item>
                        <Menu.Item
                            color="red"
                            leftSection={<IconLogout size={16} />}
                            onClick={open}
                        >
                            {translations.admin.header.logout}
                        </Menu.Item>
                    </Menu.Dropdown>
                </Menu>
            </Group>
        </Group>

        <Modal opened={opened} onClose={close} title="Logout" centered>
            Are you sure you want to logout? You will be redirected to the login page.
            <Group mt="lg" justify="flex-end">
                <AppButton onClick={close} variant="default">
                    Cancel
                </AppButton>
                <AppButton onClick={() => router.post(admin.routes.logout)} color="red">
                    Delete
                </AppButton>
            </Group>
        </Modal>
        </>
    );
}
