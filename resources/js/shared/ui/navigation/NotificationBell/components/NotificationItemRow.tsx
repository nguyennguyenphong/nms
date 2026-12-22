import { useTranslation } from '@/shared/i18n';
import { AppGroup } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import { Icon } from '@/shared/ui/icons/Icon';
import type { InboxNotificationItem } from '@/shared/ui/navigation/NotificationBell/types';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

interface NotificationItemRowProps {
    item: InboxNotificationItem;
    onSelect: (item: InboxNotificationItem) => void;
    onDismiss: (id: number) => void;
}

export default function NotificationItemRow({
    item,
    onSelect,
    onDismiss,
}: NotificationItemRowProps) {
    const { t } = useTranslation();

    return (
        <div className="border-b border-gray-100 px-3 py-2.5 transition hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
            <AppGroup
                justify="space-between"
                align="flex-start"
                wrap="nowrap"
                gap="xs"
            >
                <button
                    type="button"
                    className="min-w-0 flex-1 text-left"
                    onClick={() => onSelect(item)}
                >
                    <AppGroup gap={6} wrap="nowrap">
                        {!item.is_read && (
                            <span className="h-2 w-2 shrink-0 rounded-full bg-blue-600" />
                        )}
                        <AppText
                            size="sm"
                            fw={item.is_read ? 500 : 700}
                            lineClamp={1}
                        >
                            {item.title}
                        </AppText>
                    </AppGroup>
                    {item.summary && (
                        <AppText size="xs" c="dimmed" lineClamp={2} mt={2}>
                            {item.summary}
                        </AppText>
                    )}
                    {item.delivered_at && (
                        <AppText size="xs" c="dimmed" mt={4}>
                            {item.delivered_at}
                        </AppText>
                    )}
                </button>

                <Tooltip label={t('templeWebAnnouncements.dismissNotification')}>
                    <AppActionIcon
                        variant="subtle"
                        color="gray"
                        size="sm"
                        aria-label={t(
                            'templeWebAnnouncements.dismissNotification',
                        )}
                        onClick={() => onDismiss(item.id)}
                    >
                        <Icon name="x" size={14} />
                    </AppActionIcon>
                </Tooltip>
            </AppGroup>
        </div>
    );
}
