import { usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useEffect } from 'react';

import type { AdminSharedProps } from '@/shared/types/admin';

const notificationColors: Record<string, string> = {
    danger: 'red',
    error: 'red',
    info: 'blue',
    success: 'green',
    warning: 'yellow',
};

export default function FlashNotifications() {
    const { flash, translations } = usePage<AdminSharedProps>().props;

    useEffect(() => {
        const toast = flash.toast;

        if (!toast) {
            return;
        }

        notifications.show({
            title: toast.type === 'success'
                ? translations.admin.notifications.success
                : translations.admin.notifications.default,
            message: toast.message,
            color: notificationColors[toast.type] ?? 'blue',
        });
    }, [flash.toast]);

    return null;
}
