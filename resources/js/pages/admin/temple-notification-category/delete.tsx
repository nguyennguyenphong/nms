import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    NotificationCategory,
    NotificationCategoryUrls,
    RelatedSummaryItem,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface NotificationCategoryDeleteProps {
    item: NotificationCategory;
    children: RelatedSummaryItem[];
    campaigns: RelatedSummaryItem[];
    urls: NotificationCategoryUrls & { delete: string };
}

export default function NotificationCategoryDelete({
    item,
    children,
    campaigns,
    urls,
}: NotificationCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                name: item.notification_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                        name: item.notification_category_name,
                    })}
                    description={t('pageHeader.templeNotificationCategoryDeleteDescription', {
                        name: item.notification_category_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.notificationCategories'),
                            href: urls.index,
                        },
                        { label: item.notification_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeNotificationCategoryDeleteTitle', {
                                name: item.notification_category_name,
                            })}
                        >
                            {t('pageHeader.templeNotificationCategoryDeleteDescription', {
                                name: item.notification_category_name,
                            })}
                        </FeedbackAlert>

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
                                        <List.Item key={child.id}>{child.title}</List.Item>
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
                                        <List.Item key={campaign.id}>{campaign.title}</List.Item>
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
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage')}
                confirmLabel={t('actions.confirm')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onConfirm={removeCategory}
                onClose={() => setConfirmOpened(false)}
            />
        </AdminLayout>
    );
}
