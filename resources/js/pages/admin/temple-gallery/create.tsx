import { Stack } from '@mantine/core';

import TempleGalleryForm from '@/features/admin/temple-gallery/components/TempleGalleryForm/TempleGalleryForm';
import type {
    PublicationStatusOption,
    TempleGalleryCategoryOption,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleGalleryCreateProps {
    categories: TempleGalleryCategoryOption[];
    publicationStatuses: PublicationStatusOption[];
    urls: TempleGalleryUrls & { store: string };
}

export default function TempleGalleryCreate({
    categories,
    publicationStatuses,
    urls,
}: TempleGalleryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeGalleryCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeGalleryCreateTitle')}
                    description={t('pageHeader.templeGalleryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeGallery'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createTempleGallery') },
                    ]}
                />

                <TempleGalleryForm
                    categories={categories}
                    publicationStatuses={publicationStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
