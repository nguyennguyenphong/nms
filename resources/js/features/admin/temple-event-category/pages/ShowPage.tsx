import { lazy } from 'react';

import type {
    EventCategory,
    EventCategoryUrls,
} from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EventCategoryShowProps {
    item: EventCategory;
    urls: EventCategoryUrls & { update: string; deleteConfirmation: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/temple-event-category/components/CategoryForm'),
);

export default function ShowPage({ item, urls }: EventCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showEventCategoryTitle', {
                name: item.event_category_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventCategoryTitle', {
                        name: item.event_category_name,
                    })}
                    description={t('pageHeader.templeEventCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.eventCategories'),
                            href: urls.index,
                        },
                        { label: item.event_category_name },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm
                        item={item}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
