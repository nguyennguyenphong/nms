import { router } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useEffect } from 'react';

import { normalizeAppError } from '@/shared/errors/normalizeError';

const NOTIFICATION_IDS = {
    network: 'global-network-error',
    offline: 'global-offline-status',
    http: 'global-http-error',
} as const;

export default function GlobalErrorListener() {
    useEffect(() => {
        if (typeof window === 'undefined') {
            return;
        }

        const handleOffline = () => {
            notifications.show({
                id: NOTIFICATION_IDS.offline,
                color: 'orange',
                title: 'Mất kết nối mạng',
                message: 'Thiết bị đang ngoại tuyến. Một số thao tác sẽ tạm thời không khả dụng.',
                autoClose: false,
            });
        };

        const handleOnline = () => {
            notifications.hide(NOTIFICATION_IDS.offline);
        };

        const removeNetworkError = router.on('networkError', (event) => {
            const normalized = normalizeAppError(event.detail.error);
            if (normalized.code === 'AbortError') {
                return;
            }
            notifications.show({
                id: NOTIFICATION_IDS.network,
                color: 'red',
                title: 'Lỗi kết nối',
                message: normalized.message,
                autoClose: 5000,
            });
        });

        const removeHttpException = router.on('httpException', (event) => {
            const status = event.detail.response?.status;
            if (status === 419 || status === 429 || status === 409) {
                event.preventDefault();
                const normalized = normalizeAppError({ status });
                notifications.show({
                    id: NOTIFICATION_IDS.http,
                    color: status === 429 ? 'yellow' : 'red',
                    title:
                        status === 419
                            ? 'Phiên làm việc hết hạn'
                            : status === 429
                                ? 'Giới hạn tần suất'
                                : 'Xung đột dữ liệu',
                    message: normalized.message,
                    autoClose: 6000,
                });
            }
        });

        window.addEventListener('offline', handleOffline);
        window.addEventListener('online', handleOnline);

        return () => {
            removeNetworkError();
            removeHttpException();
            window.removeEventListener('offline', handleOffline);
            window.removeEventListener('online', handleOnline);
        };
    }, []);

    return null;
}
