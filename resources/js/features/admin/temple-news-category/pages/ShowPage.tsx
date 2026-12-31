import { lazy } from 'react';

import type {
    NewsCategory,
    NewsCategoryUrls,
} from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NewsCategoryShowProps {
    item: NewsCategory;
    urls: NewsCategoryUrls & { update: string; deleteConfirmation: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/temple-news-category/components/CategoryForm'),
);

export default function ShowPage({ item, urls }: NewsCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showNewsCategoryTitle', {
                name: item.news_category_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsCategoryTitle', {
                        name: item.news_category_name,
                    })}
                    description={t('pageHeader.templeNewsCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.newsCategories'),
                            href: urls.index,
                        },
                        { label: item.news_category_name },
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
