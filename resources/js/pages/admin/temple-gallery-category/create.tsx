import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-gallery-category/components/CategoryForm';
import type {
    GalleryCategory,
    GalleryCategoryUrls,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface GalleryCategoryCreateProps {
    parentCategories: GalleryCategory[];
    urls: GalleryCategoryUrls & { store: string };
}

export default function GalleryCategoryCreate({
    parentCategories,
    urls,
}: GalleryCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createGalleryCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryCreateTitle')}
                    description={t('pageHeader.templeGalleryCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.galleryCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createGalleryCategory') },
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
