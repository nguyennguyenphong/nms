
import { router, usePage } from '@inertiajs/react';
import { NavLink, ScrollArea, Stack } from '@mantine/core';

import type {
    AdminNavigationIcon,
    AdminNavigationItem,
} from '@/shared/types/admin';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';

interface AdminSidebarProps {
    onNavigate: () => void;
}

const navigationIcons: Record<AdminNavigationIcon, string> = {
    activity: 'activity',
    bell: 'bell',
    book: 'book',
    building: 'building',
    calendar: 'calendarEvent',
    cash: 'cash',
    check: 'check',
    dashboard: 'dashboard',
    download: 'download',
    file: 'fileText',
    fileCheck: 'fileCheck',
    folder: 'folder',
    heart: 'heart',
    list: 'list',
    mail: 'mail',
    media: 'photo',
    menu: 'menu2',
    news: 'news',
    plus: 'activity',
    retreat: 'pray',
    settings: 'settings',
    shield: 'shield',
    users: 'users',
};

function NavigationIcon({
    name,
    size = 18,
}: {
    name: AdminNavigationIcon;
    size?: number;
}) {
    return <Icon name={navigationIcons[name] as never} size={size} />;
}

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
    const { admin } = usePage().props;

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
                <Stack gap="md" py="xs">
                    {admin.navigation.map((group) => (
                        <Stack key={group.label} gap={4}>
                            <AppText
                                size="xs"
                                fw={700}
                                c="dimmed"
                                tt="uppercase"
                                px="sm"
                                py={4}
                                className="tracking-wider"
                            >
                                {group.label}
                            </AppText>

                            {group.items.map((item) => {
                                if ('children' in item) {
                                    return (
                                        <NavLink
                                            key={item.label}
                                            label={item.label}
                                            leftSection={<NavigationIcon name={item.icon} size={18} />}
                                            active={isNavigationItemActive(item)}
                                            defaultOpened={item.active}
                                            childrenOffset={24}
                                            styles={navLinkStyles}
                                        >
                                            {item.children.map((child) => {
                                                return (
                                                    <NavLink
                                                        key={child.label}
                                                        label={child.label}
                                                        leftSection={<NavigationIcon name={child.icon} size={16} />}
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
                                        leftSection={<NavigationIcon name={item.icon} size={18} />}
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
