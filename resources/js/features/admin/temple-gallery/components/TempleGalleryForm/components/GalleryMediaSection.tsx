import { Grid, Stack } from '@mantine/core';

import CoverMediaField from '@/features/admin/temple-gallery/components/TempleGalleryForm/components/CoverMediaField';
import ExistingMediaItems from '@/features/admin/temple-gallery/components/TempleGalleryForm/components/ExistingMediaItems';
import type {
    TempleGalleryFormChange,
    TempleGalleryFormData,
} from '@/features/admin/temple-gallery/components/TempleGalleryForm/types';
import type { GalleryMediaItem } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface GalleryMediaSectionProps {
    value: TempleGalleryFormData;
    existingPhotos: GalleryMediaItem[];
    existingVideos: GalleryMediaItem[];
    errors: Partial<Record<keyof TempleGalleryFormData, string>>;
    onChange: TempleGalleryFormChange;
    clearError: (key: keyof TempleGalleryFormData) => void;
}

export default function GalleryMediaSection({
    value,
    existingPhotos,
    existingVideos,
    errors,
    onChange,
    clearError,
}: GalleryMediaSectionProps) {
    const { t } = useTranslation();

    function toggleRemoveExisting(itemId: number) {
        const exists = value.removed_item_ids.includes(itemId);
        onChange(
            'removed_item_ids',
            exists
                ? value.removed_item_ids.filter((id) => id !== itemId)
                : [...value.removed_item_ids, itemId],
        );
    }

    return (
        <SectionCard
            title={t('cards.galleryMedia')}
            description={t('cards.galleryMediaDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <CoverMediaField
                            field="thumbnail"
                            removeField="remove_thumbnail"
                            mediaValue={value.thumbnail}
                            label={t('input.labels.thumbnail')}
                            description={t('input.helptexts.thumbnailEvent')}
                            error={errors.thumbnail}
                            onChange={onChange}
                            clearError={clearError}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <CoverMediaField
                            field="banner"
                            removeField="remove_banner"
                            mediaValue={value.banner}
                            label={t('input.labels.banner')}
                            description={t('input.helptexts.bannerEvent')}
                            error={errors.banner}
                            onChange={onChange}
                            clearError={clearError}
                        />
                    </Grid.Col>
                </Grid>

                <AppDropzone
                    value={value.photos}
                    onChange={(files) => {
                        onChange('photos', files);
                        clearError('photos');
                    }}
                    accept={APP_DROPZONE_PRESETS.image.accept}
                    maxSize={10 * 1024 * 1024}
                    maxFiles={50}
                    maxTotalSize={500 * 1024 * 1024}
                    multiple
                    withAsterisk
                    label={t('input.labels.galleryPhotos')}
                    description={t('input.helptexts.galleryPhotos')}
                    error={errors.photos}
                />

                <ExistingMediaItems
                    photos={existingPhotos}
                    removedIds={value.removed_item_ids}
                    onToggleRemove={toggleRemoveExisting}
                />

                <AppDropzone
                    value={value.videos}
                    onChange={(files) => {
                        onChange('videos', files);
                        clearError('videos');
                    }}
                    accept={APP_DROPZONE_PRESETS.video.accept}
                    maxSize={100 * 1024 * 1024}
                    maxFiles={2}
                    maxTotalSize={200 * 1024 * 1024}
                    multiple
                    label={t('input.labels.galleryVideos')}
                    description={t('input.helptexts.galleryVideos')}
                    error={errors.videos}
                />

                <ExistingMediaItems
                    videos={existingVideos}
                    removedIds={value.removed_item_ids}
                    onToggleRemove={toggleRemoveExisting}
                />
            </Stack>
        </SectionCard>
    );
}
