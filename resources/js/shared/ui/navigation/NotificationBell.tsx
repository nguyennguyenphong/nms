import { router, usePage } from '@inertiajs/react';
import {
    ActionIcon,
    Divider,
    Indicator,
    Menu,
    Modal,
    ScrollArea,
} from '@mantine/core';
import { useCallback, useState } from 'react';

import { useTranslation } from '@/shared/i18n';
import { AppBadge, AppButton, AppGroup, AppStack } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import { Icon } from '@/shared/ui/icons/Icon';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

interface InboxNotificationItem {
    id: number;
    recipient_id: number;
    title: string;
    summary: string | null;
    content: string | null;
    priority: string | null;
    action_url: string | null;
    is_read: boolean;
    delivered_at: string | null;
}

function getXsrfToken(): string {
    if (typeof document === 'undefined') {
        return '';
    }
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match?.[1] ? decodeURIComponent(match[1]) : '';
}

export default function NotificationBell() {
    const { t } = useTranslation();
    const { notifications: sharedNotifications } = usePage().props as unknown as {
        notifications?: { unreadCount?: number };
    };

    const [unreadCount, setUnreadCount] = useState<number>(
        sharedNotifications?.unreadCount ?? 0,
    );
    const [items, setItems] = useState<InboxNotificationItem[]>([]);
    const [loading, setLoading] = useState(false);
    const [selectedItem, setSelectedItem] =
        useState<InboxNotificationItem | null>(null);

    const fetchInbox = useCallback(async () => {
        setLoading(true);
        try {
            const response = await fetch(
                '/api/v1/me/notifications?per_page=10',
                {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                },
            );
            if (!response.ok) {
                return;
            }
            const json = (await response.json()) as {
                data?: InboxNotificationItem[];
                meta?: { unread_count?: number };
            };
            setItems(json.data ?? []);
            if (typeof json.meta?.unread_count === 'number') {
                setUnreadCount(json.meta.unread_count);
            }
        } finally {
            setLoading(false);
        }
    }, []);

    const handleMarkRead = async (item: InboxNotificationItem) => {
        setSelectedItem(item);
        if (!item.is_read) {
            setItems((prev) =>
                prev.map((row) =>
                    row.id === item.id ? { ...row, is_read: true } : row,
                ),
            );
            setUnreadCount((prev) => Math.max(0, prev - 1));

            const response = await fetch(
                `/api/v1/me/notifications/${item.id}/read`,
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                        'X-XSRF-TOKEN': getXsrfToken(),
                    },
                },
            );
            if (response.ok) {
                const json = (await response.json()) as {
                    unread_count?: number;
                };
                if (typeof json.unread_count === 'number') {
                    setUnreadCount(json.unread_count);
                }
            }
        }
    };

    const handleMarkAllRead = async () => {
        setItems((prev) => prev.map((row) => ({ ...row, is_read: true })));
        setUnreadCount(0);

        await fetch('/api/v1/me/notifications/read-all', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': getXsrfToken(),
            },
        });
    };

    const handleDismiss = async (id: number) => {
        const target = items.find((row) => row.id === id);
        setItems((prev) => prev.filter((row) => row.id !== id));
        if (target && !target.is_read) {
            setUnreadCount((prev) => Math.max(0, prev - 1));
        }

        const response = await fetch(`/api/v1/me/notifications/${id}/dismiss`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': getXsrfToken(),
            },
        });
        if (response.ok) {
            const json = (await response.json()) as { unread_count?: number };
            if (typeof json.unread_count === 'number') {
                setUnreadCount(json.unread_count);
            }
        }
    };

    const displayCount = Math.max(
        unreadCount,
        items.length === 0 ? (sharedNotifications?.unreadCount ?? 0) : 0,
    );

    return (
        <>
            <Menu
                position="bottom-end"
                width={360}
                withinPortal
                onOpen={() => {
                    void fetchInbox();
                }}
            >
                <Menu.Target>
                    <Tooltip label={t('templeWebAnnouncements.inboxTitle')} withArrow>
                        <Indicator
                            inline
                            label={displayCount > 99 ? '99+' : displayCount}
                            size={16}
                            color="red"
                            disabled={displayCount <= 0}
                        >
                            <ActionIcon
                                variant="default"
                                size="lg"
                                aria-label={t(
                                    'templeWebAnnouncements.inboxTitle',
                                )}
                            >
                                <Icon name="bell" size={18} />
                            </ActionIcon>
                        </Indicator>
                    </Tooltip>
                </Menu.Target>

                <Menu.Dropdown p={0}>
                    <AppGroup
                        justify="space-between"
                        px="sm"
                        py="xs"
                        wrap="nowrap"
                    >
                        <AppText fw={600} size="sm">
                            {t('templeWebAnnouncements.inboxTitle')}
                        </AppText>
                        {displayCount > 0 && (
                            <AppButton
                                variant="subtle"
                                size="xs"
                                onClick={() => {
                                    void handleMarkAllRead();
                                }}
                            >
                                {t('templeWebAnnouncements.markAllRead')}
                            </AppButton>
                        )}
                    </AppGroup>
                    <Divider />

                    <ScrollArea.Autosize mah={360}>
                        {loading && items.length === 0 ? (
                            <AppText size="sm" c="dimmed" ta="center" py="lg">
                                ...
                            </AppText>
                        ) : items.length === 0 ? (
                            <AppText size="sm" c="dimmed" ta="center" py="lg">
                                {t('templeWebAnnouncements.noNotifications')}
                            </AppText>
                        ) : (
                            <AppStack gap={0}>
                                {items.map((item) => (
                                    <div
                                        key={item.recipient_id}
                                        className="border-b border-gray-100 px-3 py-2.5 transition hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50"
                                    >
                                        <AppGroup
                                            justify="space-between"
                                            align="flex-start"
                                            wrap="nowrap"
                                            gap="xs"
                                        >
                                            <button
                                                type="button"
                                                className="min-w-0 flex-1 text-left"
                                                onClick={() => {
                                                    void handleMarkRead(item);
                                                }}
                                            >
                                                <AppGroup gap={6} wrap="nowrap">
                                                    {!item.is_read && (
                                                        <span className="h-2 w-2 shrink-0 rounded-full bg-blue-600" />
                                                    )}
                                                    <AppText
                                                        size="sm"
                                                        fw={
                                                            item.is_read
                                                                ? 500
                                                                : 700
                                                        }
                                                        lineClamp={1}
                                                    >
                                                        {item.title}
                                                    </AppText>
                                                </AppGroup>
                                                {item.summary && (
                                                    <AppText
                                                        size="xs"
                                                        c="dimmed"
                                                        lineClamp={2}
                                                        mt={2}
                                                    >
                                                        {item.summary}
                                                    </AppText>
                                                )}
                                                {item.delivered_at && (
                                                    <AppText
                                                        size="xs"
                                                        c="dimmed"
                                                        mt={4}
                                                    >
                                                        {item.delivered_at}
                                                    </AppText>
                                                )}
                                            </button>

                                            <Tooltip
                                                label={t(
                                                    'templeWebAnnouncements.dismissNotification',
                                                )}
                                            >
                                                <AppActionIcon
                                                    variant="subtle"
                                                    color="gray"
                                                    size="sm"
                                                    aria-label={t(
                                                        'templeWebAnnouncements.dismissNotification',
                                                    )}
                                                    onClick={() => {
                                                        void handleDismiss(
                                                            item.id,
                                                        );
                                                    }}
                                                >
                                                    <Icon name="x" size={14} />
                                                </AppActionIcon>
                                            </Tooltip>
                                        </AppGroup>
                                    </div>
                                ))}
                            </AppStack>
                        )}
                    </ScrollArea.Autosize>
                </Menu.Dropdown>
            </Menu>

            <Modal
                opened={selectedItem !== null}
                onClose={() => setSelectedItem(null)}
                title={selectedItem?.title ?? ''}
                size="lg"
                centered
            >
                {selectedItem && (
                    <AppStack gap="md">
                        <AppGroup justify="space-between">
                            {selectedItem.priority && (
                                <AppBadge variant="light">
                                    {selectedItem.priority}
                                </AppBadge>
                            )}
                            {selectedItem.delivered_at && (
                                <AppText size="xs" c="dimmed">
                                    {selectedItem.delivered_at}
                                </AppText>
                            )}
                        </AppGroup>

                        {selectedItem.content ? (
                            <div
                                className="prose prose-sm max-w-none dark:prose-invert"
                                dangerouslySetInnerHTML={{
                                    __html: selectedItem.content,
                                }}
                            />
                        ) : (
                            <AppText size="sm">
                                {selectedItem.summary ?? ''}
                            </AppText>
                        )}

                        {selectedItem.action_url && (
                            <AppGroup justify="flex-end">
                                <AppButton
                                    onClick={() => {
                                        const url = selectedItem.action_url!;
                                        setSelectedItem(null);
                                        if (url.startsWith('http')) {
                                            window.open(
                                                url,
                                                '_blank',
                                                'noopener,noreferrer',
                                            );
                                            return;
                                        }
                                        router.visit(url);
                                    }}
                                >
                                    {t('templeWebAnnouncements.viewActionLink')}
                                </AppButton>
                            </AppGroup>
                        )}
                    </AppStack>
                )}
            </Modal>
        </>
    );
}
