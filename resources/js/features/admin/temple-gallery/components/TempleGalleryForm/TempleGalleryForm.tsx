import { Stack } from '@mantine/core';

import GalleryConfigurationSection from '@/features/admin/temple-gallery/components/TempleGalleryForm/GalleryConfigurationSection';
import GalleryInformationSection from '@/features/admin/temple-gallery/components/TempleGalleryForm/GalleryInformationSection';
import GalleryMediaSection from '@/features/admin/temple-gallery/components/TempleGalleryForm/GalleryMediaSection';
import useTempleGalleryForm from '@/features/admin/temple-gallery/components/TempleGalleryForm/useTempleGalleryForm';
import type { TempleGalleryFormProps } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleGalleryForm({
    item,
    categories,
    publicationStatuses,
    indexUrl,
    actionUrl,
    deleteUrl,
}: TempleGalleryFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleGalleryForm({ item, actionUrl });

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <GalleryInformationSection
                    value={form.data}
                    errors={form.errors}
                    categories={categories}
                    onChange={form.setData}
                    clearError={(key) => form.clearErrors(key)}
                />

                <GalleryMediaSection
                    value={form.data}
                    existingPhotos={item?.photos ?? []}
                    existingVideos={item?.videos ?? []}
                    errors={form.errors}
                    onChange={form.setData}
                    clearError={(key) => form.clearErrors(key)}
                />

                <GalleryConfigurationSection
                    value={form.data}
                    errors={form.errors}
                    publicationStatuses={publicationStatuses}
                    onChange={form.setData}
                    clearError={(key) => form.clearErrors(key)}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.cancel') }}
                    save={{
                        type: 'submit',
                        label: t('actions.save'),
                        loading: form.processing,
                        disabled: form.processing,
                    }}
                    delete={deleteUrl ? { show: true, href: deleteUrl } : false}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
