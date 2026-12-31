import { List, Stack } from '@mantine/core';

import type {
    NotificationCategory,
    NotificationCategoryUrls,
    RelatedSummaryItem,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface NotificationCategoryDeleteProps {
    item: NotificationCategory;
    children: RelatedSummaryItem[];
    campaigns: RelatedSummaryItem[];
    urls: NotificationCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    children,
    campaigns,
    urls,
}: NotificationCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                name: item.notification_category_name,
            })}
            pageTitle={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                name: item.notification_category_name,
            })}
            pageDescription={t(
                'pageHeader.templeNotificationCategoryDeleteDescription',
                {
                    name: item.notification_category_name,
                },
            )}
            moduleLabel={t('pageHeader.breadcrumbs.notificationCategories')}
            itemLabel={item.notification_category_name}
            alertTitle={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                name: item.notification_category_name,
            })}
            alertMessage={t(
                'pageHeader.templeNotificationCategoryDeleteDescription',
                {
                    name: item.notification_category_name,
                },
            )}
            confirmTitle={t('overlay.modal.deleteTitle')}
            confirmMessage={t('overlay.modal.deleteMessage', {
                name: item.notification_category_name,
            })}
            details={
                <Stack gap="md">
                    {children.length > 0 && (
                        <div>
                            <AppText fw={600} mb="xs">
                                {t(
                                    'templeNotificationCategory.templeNotificationCategoryDeleteChildren',
                                    { name: item.notification_category_name },
                                )}{' '}
                                ({children.length})
                            </AppText>
                            <List withPadding>
                                {children.map((child) => (
                                    <List.Item key={child.id}>
                                        {child.title}
                                    </List.Item>
                                ))}
                            </List>
                        </div>
                    )}

                    <div>
                        <AppText fw={600} mb="xs">
                            {t(
                                'templeNotificationCategory.templeNotificationCategoryDeleteCampaigns',
                                { name: item.notification_category_name },
                            )}{' '}
                            ({campaigns.length})
                        </AppText>
                        {campaigns.length > 0 ? (
                            <List withPadding>
                                {campaigns.map((campaign) => (
                                    <List.Item key={campaign.id}>
                                        {campaign.title}
                                    </List.Item>
                                ))}
                            </List>
                        ) : (
                            <AppText size="sm" c="dimmed">
                                {t(
                                    'templeNotificationCategory.templeNotificationCategoryDeleteEmpty',
                                    { name: item.notification_category_name },
                                )}
                            </AppText>
                        )}
                    </div>
                </Stack>
            }
            urls={{
                index: urls.index,
                delete: urls.delete,
            }}
        />
    );
}
