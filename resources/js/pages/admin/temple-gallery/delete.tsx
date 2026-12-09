import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    TempleGallery,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface TempleGalleryDeleteProps {
    item: TempleGallery;
    itemsCount: number;
    urls: TempleGalleryUrls & { delete: string };
}

export default function TempleGalleryDelete({
    item,
    itemsCount,
    urls,
}: TempleGalleryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeGallery() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.templeGalleryDeleteTitle', { name: item.title })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeGalleryDeleteTitle', { name: item.title })}
                    description={t('pageHeader.templeGalleryDeleteDescription', { name: item.title })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeGallery'), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeGalleryDeleteTitle', { name: item.title })}
                        >
                            {t('pageHeader.templeGalleryDeleteDescription', { name: item.title })}
                        </FeedbackAlert>

                        {itemsCount > 0 ? (
                            <AppText fw={600}>
                                {t('templeGallery.galleryItemsSummary', {
                                    name: item.title,
                                    count: itemsCount,
                                })}
                            </AppText>
                        ) : (
                            <AppText size="sm" c="dimmed">
                                {t('templeGallery.galleryDeleteEmpty', { name: item.title })}
                            </AppText>
                        )}
                    </Stack>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage')}
                confirmLabel={t('actions.confirm')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onConfirm={removeGallery}
                onClose={() => setConfirmOpened(false)}
            />
        </AdminLayout>
    );
}
