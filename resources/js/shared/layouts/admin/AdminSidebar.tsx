import { Link, usePage } from '@inertiajs/react';
import { NavLink, Stack, Text, ThemeIcon } from '@mantine/core';
import {
    IconCalendarEvent,
    IconDashboard,
    IconNews,
    IconPray,
} from '@tabler/icons-react';

import type { AdminSharedProps } from '@/shared/types/admin';

interface AdminSidebarProps {
    onNavigate: () => void;
}

export default function AdminSidebar({ onNavigate }: AdminSidebarProps) {
    const { admin, translations } = usePage<AdminSharedProps>().props;
    const currentPath = usePage().url.split('?')[0];

    const isActive = (href: string) => {
        return currentPath === new URL(href, 'http://localhost').pathname;
    };

    return (
        <Stack h="100%" justify="space-between">
            <Stack gap="xs">
                <Text size="xs" fw={700} c="dimmed" tt="uppercase" px="sm" py="xs">
                    {translations.admin.navigation.workspace}
                </Text>

                <NavLink
                    component={Link}
                    href={admin.routes.dashboard}
                    prefetch
                    label={translations.admin.navigation.overview}
                    leftSection={<IconDashboard size={18} />}
                    active={isActive(admin.routes.dashboard)}
                    onClick={onNavigate}
                />

                <Text size="xs" fw={700} c="dimmed" tt="uppercase" px="sm" pt="lg" pb="xs">
                    {translations.admin.navigation.content_management}
                </Text>

                <NavLink
                    label={translations.admin.navigation.news}
                    leftSection={<IconNews size={18} />}
                    description={translations.admin.navigation.converting}
                    disabled
                />
                <NavLink
                    label={translations.admin.navigation.events}
                    leftSection={<IconCalendarEvent size={18} />}
                    description={translations.admin.navigation.converting}
                    disabled
                />
                <NavLink
                    label={translations.admin.navigation.retreats}
                    leftSection={<IconPray size={18} />}
                    description={translations.admin.navigation.converting}
                    disabled
                />
            </Stack>

            <ThemeIcon variant="light" color="teal" size="xl" radius="md">
                <IconPray size={21} />
            </ThemeIcon>
        </Stack>
    );
}
