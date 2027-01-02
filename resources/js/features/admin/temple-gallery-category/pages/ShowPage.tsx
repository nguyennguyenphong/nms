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

interface GalleryCategoryShowProps {
    item: GalleryCategory;
    parentCategories: GalleryCategory[];
    urls: GalleryCategoryUrls & { update: string; deleteConfirmation: string };
}

const CategoryForm = lazy(
    () =>
        import('@/features/admin/temple-gallery-category/components/CategoryForm'),
);

export default function ShowPage({
    item,
    parentCategories,
    urls,
}: GalleryCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showGalleryCategoryTitle', {
                name: item.gallery_category_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryTitle', {
                        name: item.gallery_category_name,
                    })}
                    description={t('pageHeader.templeGalleryCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.galleryCategories'),
                            href: urls.index,
                        },
                        { label: item.gallery_category_name },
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
