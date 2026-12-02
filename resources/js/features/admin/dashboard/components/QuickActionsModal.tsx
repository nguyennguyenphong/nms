
import { Avatar, Group, Modal, Stack, Text } from '@mantine/core';
import { Link } from '@inertiajs/react';

import type { QuickAction } from '@/features/admin/dashboard/types';
import { Icon } from '@/shared/ui/icons/Icon';
import type { IconName } from '@/shared/ui/icons/types';

interface QuickActionsModalProps {
    actions: QuickAction[];
    opened: boolean;
    onClose: () => void;
}

const actionIcons: Record<
    QuickAction['key'],
    {
        color: string;
        icon: IconName;
    }
> = {
    history: { color: 'blue', icon: 'clock' },
    abbot: { color: 'green', icon: 'abbot' },
    event: { color: 'yellow', icon: 'calendarEvent' },
    news: { color: 'grape', icon: 'article' },
    scripture: { color: 'red', icon: 'book' },
    user: { color: 'teal', icon: 'user' },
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
                    const { color, icon } = actionIcons[action.key];

                    return (
                        <Link
                            key={action.key}
                            className="flex items-center justify-between gap-3 border-b border-slate-100 px-2 py-3 text-slate-800 no-underline transition-colors last:border-b-0 hover:bg-slate-50"
                            href={action.href}
                            onClick={onClose}
                        >
                            <Group gap="sm" wrap="nowrap">
                                <Avatar
                                    color={color}
                                    variant="light"
                                    radius="md"
                                    size="sm"
                                >
                                    <Icon name={icon} size={16} />
                                </Avatar>

                                <Text size="sm" fw={500}>
                                    {action.label}
                                </Text>
                            </Group>

                            <Icon
                                name="arrowRight"
                                size={16}
                                className="shrink-0 text-slate-400"
                            />
                        </Link>
                    );
                })}
            </Stack>
        </Modal>
    );
}
