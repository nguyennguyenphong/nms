
import { router, usePage } from '@inertiajs/react';
import { NavLink, ScrollArea, Stack } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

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
    abbot: 'abbot',
    activity: 'activity',
    announcement: 'announcement',
    award: 'award',
    bell: 'bell',
    book: 'book',
    building: 'building',
    calendar: 'calendarEvent',
    calendarEvent: 'calendarEvent',
    cash: 'cash',
    certificate: 'certificate',
    check: 'check',
    clipboardList: 'clipboardList',
    clock: 'clock',
    dashboard: 'dashboard',
    database: 'database',
    download: 'download',
    file: 'fileText',
    fileCheck: 'fileCheck',
    fileSpreadsheet: 'fileSpreadsheet',
    folder: 'folder',
    heart: 'heart',
    help: 'help',
    history: 'history',
    key: 'key',
    layout: 'layout',
    list: 'list',
    lock: 'lock',
    lockCheck: 'lockCheck',
    mail: 'mail',
    media: 'media',
    menu: 'menu2',
    menu2: 'menu2',
    messageDots: 'messageDots',
    news: 'news',
    photo: 'photo',
    plus: 'plus',
    pray: 'pray',
    retreat: 'retreat',
    settings: 'settings',
    shield: 'shield',
    shieldCheck: 'shieldCheck',
    sparkles: 'sparkles',
    tag: 'tag',
    user: 'user',
    userCheck: 'userCheck',
    userShield: 'userShield',
    users: 'users',
    usersGroup: 'usersGroup',
    volume: 'volume',
};

function NavigationIcon({
    name,
    size = 18,
}: {
    name: AdminNavigationIcon;
    size?: number;
}) {
    const resolvedName = navigationIcons[name] ?? name ?? 'list';
    return <Icon name={resolvedName as never} size={size} />;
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

const SIDEBAR_SCROLL_STORAGE_KEY = 'admin_sidebar_scroll_top';

export default function AdminSidebar({ onNavigate }: AdminSidebarProps) {
    const { props, url } = usePage();
    const { admin } = props;
    const viewportRef = useRef<HTMLDivElement>(null);
    const [openedGroups, setOpenedGroups] = useState<Record<string, boolean>>({});

    useEffect(() => {
        const viewport = viewportRef.current;
        if (!viewport) {
            return;
        }

        const saved = sessionStorage.getItem(SIDEBAR_SCROLL_STORAGE_KEY);
        if (saved !== null) {
            const parsed = Number(saved);
            if (!Number.isNaN(parsed)) {
                viewport.scrollTop = parsed;
            }
        }

        const rafId = requestAnimationFrame(() => {
            const activeItem = viewport.querySelector<HTMLElement>(
                '[data-active="true"]',
            );
            if (!activeItem) {
                return;
            }
            const itemRect = activeItem.getBoundingClientRect();
            const viewRect = viewport.getBoundingClientRect();
            if (itemRect.top < viewRect.top || itemRect.bottom > viewRect.bottom) {
                activeItem.scrollIntoView({ block: 'nearest' });
            }
        });

        return () => cancelAnimationFrame(rafId);
    }, [url]);

    const handleNavigate = (urlToVisit: string) => {
        if (viewportRef.current) {
            sessionStorage.setItem(
                SIDEBAR_SCROLL_STORAGE_KEY,
                String(viewportRef.current.scrollTop),
            );
        }
        onNavigate();
        router.visit(urlToVisit);
    };

    return (
        <Stack h="100%">
            <ScrollArea
                viewportRef={viewportRef}
                className="min-h-0 flex-1"
                offsetScrollbars
                type="auto"
                onScrollPositionChange={({ y }) => {
                    sessionStorage.setItem(SIDEBAR_SCROLL_STORAGE_KEY, String(y));
                }}
            >
                <Stack gap="md" py="xs">
                    {admin.navigation.map((group, groupIndex) => (
                        <Stack key={`${groupIndex}-${group.label}`} gap={4}>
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

                            {group.items.map((item, itemIndex) => {
                                if ('children' in item) {
                                    const groupKey = `${groupIndex}-${itemIndex}-${item.label}`;
                                    const hasActiveChild = isNavigationItemActive(item);
                                    const isOpened = hasActiveChild
                                        ? (openedGroups[groupKey] ?? true)
                                        : (openedGroups[groupKey] ?? false);

                                    return (
                                        <NavLink
                                            key={groupKey}
                                            label={item.label}
                                            leftSection={<NavigationIcon name={item.icon} size={18} />}
                                            active={hasActiveChild}
                                            opened={isOpened}
                                            onChange={(nextOpened) =>
                                                setOpenedGroups((prev) => ({
                                                    ...prev,
                                                    [groupKey]: nextOpened,
                                                }))
                                            }
                                            childrenOffset={24}
                                            styles={navLinkStyles}
                                        >
                                            {item.children.map((child, childIndex) => {
                                                return (
                                                    <NavLink
                                                        key={`${groupIndex}-${itemIndex}-${childIndex}-${child.label}`}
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
                                        key={`${groupIndex}-${itemIndex}-${item.label}`}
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
