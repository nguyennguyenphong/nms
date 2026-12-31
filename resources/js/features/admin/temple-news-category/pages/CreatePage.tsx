import { lazy } from 'react';

import type { NewsCategoryUrls } from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NewsCategoryCreateProps {
    urls: NewsCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/temple-news-category/components/CategoryForm'),
);

export default function CreatePage({ urls }: NewsCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createNewsCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsCategoryCreateTitle')}
                    description={t('pageHeader.templeNewsCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.newsCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createNewsCategory') },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm indexUrl={urls.index} actionUrl={urls.store} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
