import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-notification-category/components/CategoryForm';
import type {
    NotificationCategory,
    NotificationCategoryUrls,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NotificationCategoryCreateProps {
    parentCategories: NotificationCategory[];
    urls: NotificationCategoryUrls & { store: string };
}

export default function NotificationCategoryCreate({
    parentCategories,
    urls,
}: NotificationCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeNotificationCategoryCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationCategoryCreateTitle')}
                    description={t('pageHeader.templeNotificationCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.notificationCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createNotificationCategory') },
                    ]}
                />

                <CategoryForm
                    parentCategories={parentCategories}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
