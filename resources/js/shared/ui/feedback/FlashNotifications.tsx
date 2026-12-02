import { usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useEffect, useRef } from 'react';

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
    const lastToast = useRef<AdminSharedProps['flash']['toast']>(null);
    const successTitle = translations.admin.notifications.success;
    const defaultTitle = translations.admin.notifications.default;

    useEffect(() => {
        const toast = flash.toast;

        if (!toast) {
            lastToast.current = null;

            return;
        }

        if (lastToast.current === toast) {
            return;
        }

        lastToast.current = toast;

        notifications.show({
            title: toast.type === 'success'
                ? successTitle
                : defaultTitle,
            message: toast.message,
            color: notificationColors[toast.type] ?? 'blue',
        });
    }, [defaultTitle, flash.toast, successTitle]);

    return null;
}
