import { useEffect, useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import {
    Avatar,
    Burger,
    Group,
    Menu,
    ActionIcon,
    Image,
    useComputedColorScheme,
    useMantineColorScheme,
} from '@mantine/core';
import { useDisclosure } from '@mantine/hooks';

import type { AdminSharedProps } from '@/shared/types/admin';
import LanguageSwitcher from '@/shared/ui/navigation/LanguageSwitcher';
import NotificationBell from '@/shared/ui/navigation/NotificationBell/NotificationBell';
import TextField from '@/shared/ui/forms/TextField';
import AppButton from '@/shared/ui/actions/AppButton';
import { useTranslation } from '@/shared/i18n';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import { Icon } from '@/shared/ui/icons/Icon';
import AppText from '@/shared/ui/typography/AppText';

interface AdminHeaderProps {
    admin: AdminSharedProps['admin'];
    title: string;
    mobileOpened: boolean;
    onToggleMobile: () => void;
}

function resolveLogoUrl(logo: string | null | undefined): string {
    const trimmed = logo?.trim();
    if (!trimmed) {
        return '/assets/images/logo.jpg';
    }

    if (trimmed.startsWith('http://') || trimmed.startsWith('https://') || trimmed.startsWith('/')) {
        return trimmed;
    }

    return `/${trimmed}`;
}

export default function AdminHeader({
    admin,
    title,
    mobileOpened,
    onToggleMobile,
}: AdminHeaderProps) {
    const { t } = useTranslation();
    const { locale, localeOptions } = usePage().props;
    const username = admin.user?.username ?? t('layout.header.admin');
    const initials = username.slice(0, 2).toLocaleUpperCase(locale);
    const templeLogo = resolveLogoUrl(admin.templeInfo?.logo);
    const templeName = admin.templeInfo?.name?.trim() || 'NMS';
    const templeSlogan = admin.templeInfo?.slogan?.trim() || title;
    const [opened, { open, close }] = useDisclosure(false);

    const { setColorScheme } = useMantineColorScheme();
    const computedColorScheme = useComputedColorScheme('light', {
        getInitialValueInEffect: true,
    });
    const isDark = computedColorScheme === 'dark';

    const toggleColorScheme = () => {
        const nextScheme = isDark ? 'light' : 'dark';
        setColorScheme(nextScheme);
        document.documentElement.classList.toggle('dark', nextScheme === 'dark');
    };

    const [isFullscreen, setIsFullscreen] = useState(false);

    useEffect(() => {
        const handleFullscreenChange = () => {
            setIsFullscreen(Boolean(document.fullscreenElement));
        };

        document.addEventListener('fullscreenchange', handleFullscreenChange);

        return () => {
            document.removeEventListener('fullscreenchange', handleFullscreenChange);
        };
    }, []);

    const toggleFullscreen = async () => {
        try {
            if (document.fullscreenElement) {
                await document.exitFullscreen();
            } else {
                await document.documentElement.requestFullscreen();
            }
        } catch (error) {
            console.error('Unable to toggle fullscreen:', error);
        }
    };

    return (
        <>
            <Group
                h="100%"
                px={{ base: 16, sm: 20, lg: 28, xl: 32 }}
                gap="sm"
                wrap="nowrap"
                justify="space-between"
            >
                <Group gap="sm" wrap="nowrap" flex="0 0 auto">
                    <Burger
                        opened={mobileOpened}
                        onClick={onToggleMobile}
                        hiddenFrom="md"
                        size="sm"
                        aria-label={t('layout.header.toggleSidebar')}
                    />

                    <Group
                        gap="xs"
                        wrap="nowrap"
                        onClick={() => router.visit(admin.routes.dashboard)}
                        className="cursor-pointer"
                    >
                        <Image
                            src={templeLogo}
                            alt={templeName}
                            w={36}
                            h={36}
                            fit="contain"
                            radius="sm"
                        />

                        <div className="min-w-0">
                            <AppText fw={700} size="sm" truncate>
                                {templeName}
                            </AppText>
                            <AppText size="xs" c="dimmed" visibleFrom="sm" truncate>
                                {templeSlogan}
                            </AppText>
                        </div>
                    </Group>
                </Group>

                <Group
                    gap="xs"
                    wrap="nowrap"
                    flex="1 1 0"
                    justify="flex-end"
                    miw={0}
                >
                    <div className="min-w-0 flex-1" style={{ maxWidth: 420 }}>
                        <div className="hidden sm:block">
                            <TextField
                                leftSection={<Icon name="search" size={16} />}
                                placeholder={t('layout.header.searchQuickly')}
                                type="search"
                            />
                        </div>
                    </div>

                    <NotificationBell />

                    <LanguageSwitcher
                        locale={locale}
                        options={localeOptions}
                        switchUrl={admin.routes.localeSwitch}
                        label={t('layout.header.language')}
                    />

                    <Tooltip
                        label={
                            isDark
                                ? t('layout.header.switchToLightMode')
                                : t('layout.header.switchToDarkMode')
                        }
                        position="bottom"
                        withArrow
                    >
                        <ActionIcon
                            variant="default"
                            aria-label={
                                isDark
                                    ? t('layout.header.switchToLightMode')
                                    : t('layout.header.switchToDarkMode')
                            }
                            size="lg"
                            flex="0 0 auto"
                            onClick={toggleColorScheme}
                        >
                            {isDark ? (
                                <Icon name="sun" size={18} />
                            ) : (
                                <Icon name="moon" size={18} />
                            )}
                        </ActionIcon>
                    </Tooltip>

                    <Tooltip
                        label={isFullscreen ? t('overlay.tooltip.exitFullscreen') : t('overlay.tooltip.enterFullscreen')}
                        position="bottom"
                        withArrow
                    >
                        <ActionIcon
                            variant="default"
                            aria-label={isFullscreen ? t('overlay.tooltip.exitFullscreen') : t('overlay.tooltip.enterFullscreen')}
                            size="lg"
                            flex="0 0 auto"
                            onClick={toggleFullscreen}
                        >
                            {isFullscreen ? (
                                <Icon name="minimize" size={18} />
                            ) : (
                                <Icon name="maximize" size={18} />
                            )}
                        </ActionIcon>
                    </Tooltip>

                    <Menu position="bottom-end" width={200} trigger="hover" withinPortal>
                        <Menu.Target>
                            <AppButton variant="default" p={6}>
                                <Group gap="xs" wrap="nowrap">
                                    <Avatar color="blue" radius="xl" size={34}>
                                        {initials}
                                    </Avatar>

                                    <AppText size="sm" fw={600} visibleFrom="sm" lineClamp={1}>
                                        {username}
                                    </AppText>

                                    <Icon name="chevronDown" size={14} />
                                </Group>
                            </AppButton>
                        </Menu.Target>

                        <Menu.Dropdown>
                            {admin.user?.email && (
                                <Menu.Label>{admin.user.username}</Menu.Label>
                            )}

                            <Menu.Item
                                leftSection={<Icon name="settings" size={16} />}
                                onClick={() => router.post(admin.routes.settings)}
                            >
                                {t('layout.header.settings')}
                            </Menu.Item>

                            <Menu.Item
                                leftSection={<Icon name="sunMoon" size={16} />}
                                onClick={() => router.post(admin.routes.appearance)}
                            >
                                {t('layout.header.appearance')}
                            </Menu.Item>

                            <Menu.Item
                                leftSection={<Icon name="shieldCheck" size={16} />}
                                onClick={() => router.post(admin.routes.security)}
                            >
                                {t('layout.header.security')}
                            </Menu.Item>

                            <Menu.Item
                                color="red"
                                leftSection={<Icon name="logout" size={16} />}
                                onClick={open}
                            >
                                {t('layout.header.logout')}
                            </Menu.Item>
                        </Menu.Dropdown>
                    </Menu>
                </Group>
            </Group>

            <ConfirmDialog
                opened={opened}
                title={t('overlay.modal.titleLogout')}
                message={t('overlay.modal.messageLogout')}
                onClose={close}
                onConfirm={() => router.post(admin.routes.logout)}
                cancelLabel={t('actions.cancel')}
                confirmLabel={t('actions.confirm')}
            />
        </>
    );
}
