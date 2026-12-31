import { lazy } from 'react';

import type { EventCategoryUrls } from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EventCategoryCreateProps {
    urls: EventCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/temple-event-category/components/CategoryForm'),
);

export default function CreatePage({ urls }: EventCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createEventCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventCategoryCreateTitle')}
                    description={t('pageHeader.templeEventCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.eventCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createEventCategory') },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm indexUrl={urls.index} actionUrl={urls.store} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
