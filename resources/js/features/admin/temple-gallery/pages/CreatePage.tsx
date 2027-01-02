import { lazy } from 'react';

import type {
    PublicationStatusOption,
    TempleGalleryCategoryOption,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleGalleryCreateProps {
    categories: TempleGalleryCategoryOption[];
    publicationStatuses: PublicationStatusOption[];
    urls: TempleGalleryUrls & { store: string };
}

const TempleGalleryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-gallery/components/TempleGalleryForm/TempleGalleryForm'
        ),
);

export default function TempleGalleryCreatePage({
    categories,
    publicationStatuses,
    urls,
}: TempleGalleryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeGalleryCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeGalleryCreateTitle')}
                    description={t('pageHeader.templeGalleryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeGallery'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleGallery',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <TempleGalleryForm
                        categories={categories}
                        publicationStatuses={publicationStatuses}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
