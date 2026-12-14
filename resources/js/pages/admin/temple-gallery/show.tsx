import { Stack } from '@mantine/core';

import TempleGalleryForm from '@/features/admin/temple-gallery/components/TempleGalleryForm/TempleGalleryForm';
import type {
    PublicationStatusOption,
    TempleGallery,
    TempleGalleryCategoryOption,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleGalleryShowProps {
    item: TempleGallery;
    categories: TempleGalleryCategoryOption[];
    publicationStatuses: PublicationStatusOption[];
    urls: TempleGalleryUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

export default function TempleGalleryShow({
    item,
    categories,
    publicationStatuses,
    urls,
}: TempleGalleryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.title}>
            <Stack gap="md">
                <PageHeader
                    title={item.title}
                    description={t('pageHeader.templeGalleryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeGallery'), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <TempleGalleryForm
                    item={item}
                    categories={categories}
                    publicationStatuses={publicationStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
