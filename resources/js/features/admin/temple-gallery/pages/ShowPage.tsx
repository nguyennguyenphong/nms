import { lazy } from 'react';

import type {
    PublicationStatusOption,
    TempleGallery,
    TempleGalleryCategoryOption,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleGalleryShowProps {
    item: TempleGallery;
    categories: TempleGalleryCategoryOption[];
    publicationStatuses: PublicationStatusOption[];
    urls: TempleGalleryUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

const TempleGalleryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-gallery/components/TempleGalleryForm/TempleGalleryForm'
        ),
);

export default function TempleGalleryShowPage({
    item,
    categories,
    publicationStatuses,
    urls,
}: TempleGalleryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.title}>
            <AppStack>
                <PageHeader
                    title={item.title}
                    description={t('pageHeader.templeGalleryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeGallery'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <LazySection height={360}>
                    <TempleGalleryForm
                        item={item}
                        categories={categories}
                        publicationStatuses={publicationStatuses}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
