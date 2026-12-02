
import { router, usePage } from '@inertiajs/react';
import { NavLink, ScrollArea, Stack, Text } from '@mantine/core';
import {
    IconActivity,
    IconBell,
    IconBook,
    IconBuilding,
    IconCalendarEvent,
    IconCash,
    IconCheck,
    IconDashboard,
    IconFileText,
    IconFolder,
    IconHeart,
    IconList,
    IconMail,
    IconMenu2,
    IconNews,
    IconPhoto,
    IconPlus,
    IconPray,
    IconSettings,
    IconShield,
    IconUsers,
} from '@tabler/icons-react';
import type { ComponentType } from 'react';

import type {
    AdminNavigationIcon,
    AdminNavigationItem,
    AdminSharedProps,
} from '@/shared/types/admin';

interface AdminSidebarProps {
    onNavigate: () => void;
}

const navigationIcons: Record<
    AdminNavigationIcon,
    ComponentType<{ size?: number; stroke?: number }>
> = {
    activity: IconActivity,
    bell: IconBell,
    book: IconBook,
    building: IconBuilding,
    calendar: IconCalendarEvent,
    cash: IconCash,
    check: IconCheck,
    dashboard: IconDashboard,
    file: IconFileText,
    folder: IconFolder,
    heart: IconHeart,
    list: IconList,
    mail: IconMail,
    media: IconPhoto,
    menu: IconMenu2,
    news: IconNews,
    plus: IconPlus,
    retreat: IconPray,
    settings: IconSettings,
    shield: IconShield,
    users: IconUsers,
};

const navLinkStyles = {
    root: {
        borderRadius: 'var(--mantine-radius-md)',
    },
};

function isNavigationItemActive(item: AdminNavigationItem): boolean {
    return (
        item.active ||
        ('children' in item && item.children.some(isNavigationItemActive))
    );
}

export default function AdminSidebar({ onNavigate }: AdminSidebarProps) {
    const { admin } = usePage<AdminSharedProps>().props;

    const handleNavigate = (url: string) => {
        onNavigate();
        router.visit(url);
    };

    return (
        <Stack h="100%">
            <ScrollArea
                className="min-h-0 flex-1"
                offsetScrollbars
                type="auto"
            >
                <Stack gap="lg" py="xs">
                    {admin.navigation.map((group) => (
                        <Stack key={group.label} gap={4}>
                            <Text
                                size="xs"
                                fw={700}
                                c="dimmed"
                                tt="uppercase"
                                px="sm"
                                py={4}
                                className="tracking-wider"
                            >
                                {group.label}
                            </Text>

                            {group.items.map((item) => {
                                const Icon = navigationIcons[item.icon];

                                if ('children' in item) {
                                    return (
                                        <NavLink
                                            key={item.label}
                                            label={item.label}
                                            leftSection={<Icon size={18} />}
                                            active={isNavigationItemActive(item)}
                                            defaultOpened={item.active}
                                            childrenOffset={24}
                                            styles={navLinkStyles}
                                        >
                                            {item.children.map((child) => {
                                                const ChildIcon =
                                                    navigationIcons[child.icon];

                                                return (
                                                    <NavLink
                                                        key={child.label}
                                                        label={child.label}
                                                        leftSection={
                                                            <ChildIcon size={16} />
                                                        }
                                                        active={child.active}
                                                        onClick={() =>
                                                            handleNavigate(child.href)
                                                        }
                                                        styles={navLinkStyles}
                                                    />
                                                );
                                            })}
                                        </NavLink>
                                    );
                                }

                                return (
                                    <NavLink
                                        key={item.label}
                                        label={item.label}
                                        leftSection={<Icon size={18} />}
                                        active={item.active}
                                        onClick={() => handleNavigate(item.href)}
                                        styles={navLinkStyles}
                                    />
                                );
                            })}
                        </Stack>
                    ))}
                </Stack>
            </ScrollArea>
        </Stack>
    );
}
