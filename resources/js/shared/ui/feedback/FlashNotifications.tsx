import { usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useEffect, useRef } from 'react';

import type { AdminSharedProps } from '@/shared/types/admin';
import { useTranslation } from '@/shared/i18n';

const notificationColors: Record<string, string> = {
    danger: 'red',
    error: 'red',
    info: 'blue',
    success: 'green',
    warning: 'yellow',
};

export default function FlashNotifications() {
    const { flash } = usePage<AdminSharedProps>().props;
    const { t } = useTranslation();

    const lastFlash = useRef<string | null>(null);

    const successTitle = t('notifications.success');
    const warningTitle = t('notifications.warning');
    const errorTitle = t('notifications.error');
    const infoTitle = t('notifications.info');
    const defaultTitle = t('notifications.default');

    useEffect(() => {
        if (!flash.type || !flash.message) {
            lastFlash.current = null;
            return;
        }

        const flashKey = `${flash.type}:${flash.message}`;

        if (lastFlash.current === flashKey) {
            return;
        }

        lastFlash.current = flashKey;

        const title =
            flash.type === 'success'
                ? successTitle
                : flash.type === 'warning'
                  ? warningTitle
                  : flash.type === 'error'
                    ? errorTitle
                    : flash.type === 'info'
                      ? infoTitle
                      : defaultTitle;

        notifications.show({
            title,
            message: flash.message,
            color: notificationColors[flash.type] ?? 'blue',
        });
    }, [
        flash.type,
        flash.message,
        successTitle,
        warningTitle,
        errorTitle,
        infoTitle,
        defaultTitle,
    ]);
}
