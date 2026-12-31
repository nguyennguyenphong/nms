import { lazy } from 'react';

import type {
    NotificationCategory,
    NotificationCategoryUrls,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NotificationCategoryShowProps {
    item: NotificationCategory;
    parentCategories: NotificationCategory[];
    urls: NotificationCategoryUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-category/components/CategoryForm'
        ),
);

export default function ShowPage({
    item,
    parentCategories,
    urls,
}: NotificationCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.notification_category_name}>
            <AppStack>
                <PageHeader
                    title={item.notification_category_name}
                    description={t(
                        'pageHeader.templeNotificationCategoryDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.notificationCategories',
                            ),
                            href: urls.index,
                        },
                        { label: item.notification_category_name },
                    ]}
                />

                <LazySection height={360}>
                    <CategoryForm
                        item={item}
                        parentCategories={parentCategories}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
