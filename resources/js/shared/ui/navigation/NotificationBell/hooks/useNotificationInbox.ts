import { usePage } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import type { InboxNotificationItem } from '@/shared/ui/navigation/NotificationBell/types';
import { getXsrfToken } from '@/shared/ui/navigation/NotificationBell/utils/xsrf';

export function useNotificationInbox() {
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
        if (item.is_read) {
            return;
        }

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
            const json = (await response.json()) as { unread_count?: number };
            if (typeof json.unread_count === 'number') {
                setUnreadCount(json.unread_count);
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

    return {
        items,
        loading,
        selectedItem,
        displayCount,
        setSelectedItem,
        fetchInbox,
        handleMarkRead,
        handleMarkAllRead,
        handleDismiss,
    };
}
