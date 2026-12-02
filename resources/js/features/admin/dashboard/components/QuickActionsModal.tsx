import { Avatar, Group, Modal, Stack, Text } from '@mantine/core';
import {
    IconArticle,
    IconArrowRight,
    IconBook,
    IconCalendarEvent,
    IconClock,
    IconId,
    IconUser,
} from '@tabler/icons-react';
import { Link } from '@inertiajs/react';
import type { ComponentType } from 'react';

import type { QuickAction } from '@/features/admin/dashboard/types';

interface QuickActionsModalProps {
    actions: QuickAction[];
    opened: boolean;
    onClose: () => void;
}

const actionIcons: Record<
    QuickAction['key'],
    {
        color: string;
        icon: ComponentType<{ size?: number; stroke?: number }>;
    }
> = {
    history: { color: 'blue', icon: IconClock },
    abbot: { color: 'green', icon: IconId },
    event: { color: 'yellow', icon: IconCalendarEvent },
    news: { color: 'grape', icon: IconArticle },
    scripture: { color: 'red', icon: IconBook },
    user: { color: 'teal', icon: IconUser },
};

export default function QuickActionsModal({
    actions,
    opened,
    onClose,
}: QuickActionsModalProps) {
    return (
        <Modal
            centered
            onClose={onClose}
            opened={opened}
            size="sm"
            title="Truy cập nhanh"
        >
            <Stack gap={0}>
                {actions.map((action) => {
                    const { color, icon: Icon } = actionIcons[action.key];

                    return (
                        <Link
                            key={action.key}
                            className="flex items-center justify-between gap-3 border-b border-slate-100 px-2 py-3 text-slate-800 no-underline transition-colors last:border-b-0 hover:bg-slate-50"
                            href={action.href}
                            onClick={onClose}
                        >
                            <Group gap="sm" wrap="nowrap">
                                <Avatar color={color} variant="light" radius="md" size="sm">
                                    <Icon size={16} />
                                </Avatar>
                                <Text size="sm" fw={500}>
                                    {action.label}
                                </Text>
                            </Group>
                            <IconArrowRight size={16} className="shrink-0 text-slate-400" />
                        </Link>
                    );
                })}
            </Stack>
        </Modal>
    );
}
