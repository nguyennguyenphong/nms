import {
    ActionIcon,
    Divider,
    Indicator,
    Menu,
    ScrollArea,
    Loader,
} from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import { AppButton, AppGroup, AppStack } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import NotificationDetailModal from '@/shared/ui/navigation/NotificationBell/components/NotificationDetailModal';
import NotificationItemRow from '@/shared/ui/navigation/NotificationBell/components/NotificationItemRow';
import { useNotificationInbox } from '@/shared/ui/navigation/NotificationBell/hooks/useNotificationInbox';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

export default function NotificationBell() {
    const { t } = useTranslation();
    const {
        items,
        loading,
        selectedItem,
        displayCount,
        setSelectedItem,
        fetchInbox,
        handleMarkRead,
        handleMarkAllRead,
        handleDismiss,
    } = useNotificationInbox();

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
                    <Tooltip
                        label={t('templeWebAnnouncements.inboxTitle')}
                        withArrow
                    >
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
                            <div className="flex h-full w-full items-center justify-center">
                                <Loader color="blue" type="dots" />
                            </div>
                        ) : items.length === 0 ? (
                            <AppText size="sm" c="dimmed" ta="center" py="lg">
                                {t('templeWebAnnouncements.noNotifications')}
                            </AppText>
                        ) : (
                            <AppStack gap={0}>
                                {items.map((item) => (
                                    <NotificationItemRow
                                        key={item.recipient_id}
                                        item={item}
                                        onSelect={(row) => {
                                            void handleMarkRead(row);
                                        }}
                                        onDismiss={(id) => {
                                            void handleDismiss(id);
                                        }}
                                    />
                                ))}
                            </AppStack>
                        )}
                    </ScrollArea.Autosize>
                </Menu.Dropdown>
            </Menu>

            <NotificationDetailModal
                item={selectedItem}
                onClose={() => setSelectedItem(null)}
            />
        </>
    );
}
