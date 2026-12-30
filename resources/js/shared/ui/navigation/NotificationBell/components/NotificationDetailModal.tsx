import { router } from '@inertiajs/react';
import { Modal } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import { AppBadge, AppButton, AppGroup, AppStack } from '@/shared/ui';
import SafeHtml from '@/shared/ui/data-display/SafeHtml';
import type { InboxNotificationItem } from '@/shared/ui/navigation/NotificationBell/types';
import { isSafeActionUrl } from '@/shared/ui/navigation/NotificationBell/utils/xsrf';
import AppText from '@/shared/ui/typography/AppText';

interface NotificationDetailModalProps {
    item: InboxNotificationItem | null;
    onClose: () => void;
}

export default function NotificationDetailModal({
    item,
    onClose,
}: NotificationDetailModalProps) {
    const { t } = useTranslation();

    return (
        <Modal
            opened={item !== null}
            onClose={onClose}
            title={item?.title ?? ''}
            size="lg"
            centered
        >
            {item && (
                <AppStack gap="md">
                    <AppGroup justify="space-between">
                        {item.priority && (
                            <AppBadge variant="light">{item.priority}</AppBadge>
                        )}
                        {item.delivered_at && (
                            <AppText size="xs" c="dimmed">
                                {item.delivered_at}
                            </AppText>
                        )}
                    </AppGroup>

                    {item.content ? (
                        <SafeHtml
                            className="prose prose-sm max-w-none dark:prose-invert"
                            html={item.content}
                        />
                    ) : (
                        <AppText size="sm">{item.summary ?? ''}</AppText>
                    )}

                    {isSafeActionUrl(item.action_url) && (
                        <AppGroup justify="flex-end">
                            <AppButton
                                onClick={() => {
                                    const url = item.action_url!;
                                    onClose();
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
    );
}
