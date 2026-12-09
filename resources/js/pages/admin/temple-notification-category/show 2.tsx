import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-notification-category/components/CategoryForm';
import type {
    NotificationCategory,
    NotificationCategoryUrls,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NotificationCategoryShowProps {
    item: NotificationCategory;
    parentCategories: NotificationCategory[];
    urls: NotificationCategoryUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

export default function NotificationCategoryShow({
    item,
    parentCategories,
    urls,
}: NotificationCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.notification_category_name}>
            <Stack gap="md">
                <PageHeader
                    title={item.notification_category_name}
                    description={t('pageHeader.templeNotificationCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.notificationCategories'),
                            href: urls.index,
                        },
                        { label: item.notification_category_name },
                    ]}
                />

                <CategoryForm
                    item={item}
                    parentCategories={parentCategories}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
