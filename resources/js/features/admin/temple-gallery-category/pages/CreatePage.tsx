import { lazy } from 'react';

import type {
    GalleryCategory,
    GalleryCategoryUrls,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface GalleryCategoryCreateProps {
    parentCategories: GalleryCategory[];
    urls: GalleryCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () =>
        import('@/features/admin/temple-gallery-category/components/CategoryForm'),
);

export default function CreatePage({
    parentCategories,
    urls,
}: GalleryCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createGalleryCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryCreateTitle')}
                    description={t(
                        'pageHeader.templeGalleryCategoryCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.galleryCategories'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createGalleryCategory',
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
