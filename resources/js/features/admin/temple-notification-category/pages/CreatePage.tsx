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

interface NotificationCategoryCreateProps {
    parentCategories: NotificationCategory[];
    urls: NotificationCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-category/components/CategoryForm'
        ),
);

export default function CreatePage({
    parentCategories,
    urls,
}: NotificationCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('pageHeader.templeNotificationCategoryCreateTitle')}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNotificationCategoryCreateTitle')}
                    description={t(
                        'pageHeader.templeNotificationCategoryCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.notificationCategories',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createNotificationCategory',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <CategoryForm
                        parentCategories={parentCategories}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
