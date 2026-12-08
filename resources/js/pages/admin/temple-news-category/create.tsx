import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-news-category/components/CategoryForm';
import type { NewsCategoryUrls } from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NewsCategoryCreateProps {
    urls: NewsCategoryUrls & { store: string };
}

export default function NewsCategoryCreate({
    urls,
}: NewsCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createNewsCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNewsCategoryCreateTitle')}
                    description={t('pageHeader.templeNewsCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.newsCategories'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createNewsCategory') },
                    ]}
                />
                <CategoryForm
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
