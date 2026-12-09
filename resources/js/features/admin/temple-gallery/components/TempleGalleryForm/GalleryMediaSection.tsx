import { ActionIcon, Badge, Box, Grid, Group, Image, SimpleGrid, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    GalleryMediaItem,
    TempleGalleryFormValues,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface GalleryMediaSectionProps {
    value: TempleGalleryFormValues;
    existingPhotos: GalleryMediaItem[];
    existingVideos: GalleryMediaItem[];
    errors: Partial<Record<keyof TempleGalleryFormValues, string>>;
    onChange: <K extends keyof TempleGalleryFormValues>(
        key: K,
        nextValue: TempleGalleryFormValues[K],
    ) => void;
    clearError: (key: keyof TempleGalleryFormValues) => void;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

function CoverField({
    field,
    removeField,
    mediaValue,
    label,
    description,
    error,
    onChange,
    clearError,
}: {
    field: 'thumbnail' | 'banner';
    removeField: 'remove_thumbnail' | 'remove_banner';
    mediaValue: File | string | null;
    label: string;
    description: string;
    error?: string;
    onChange: GalleryMediaSectionProps['onChange'];
    clearError: GalleryMediaSectionProps['clearError'];
}) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () => (mediaValue instanceof File ? URL.createObjectURL(mediaValue) : null),
        [mediaValue],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        mediaValue instanceof File
            ? objectUrl
            : typeof mediaValue === 'string' && mediaValue.trim() !== ''
              ? resolveExistingUrl(mediaValue)
              : null;

    return (
        <Stack gap="sm">
            <AppDropzone
                value={mediaValue instanceof File ? [mediaValue] : []}
                onChange={(files) => {
                    const nextFile = files[0] ?? null;
                    onChange(field, nextFile);
                    if (nextFile) {
                        onChange(removeField, false);
                    }
                    clearError(field);
                }}
                accept={APP_DROPZONE_PRESETS.image.accept}
                maxSize={5 * 1024 * 1024}
                maxFiles={1}
                maxTotalSize={5 * 1024 * 1024}
                multiple={false}
                label={label}
                description={description}
                error={error}
                showFileList={false}
            />
            {previewUrl && (
                <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                    <Image
                        src={previewUrl}
                        alt={label}
                        radius="md"
                        h={160}
                        w="100%"
                        fit="cover"
                    />
                    <Group justify="space-between" align="center" mt="xs" px={4}>
                        <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                            {mediaValue instanceof File ? mediaValue.name : mediaValue}
                        </Text>
                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                            <ActionIcon
                                variant="light"
                                color="red"
                                size="sm"
                                radius="xl"
                                aria-label={`${t('actions.delete')} ${label}`}
                                onClick={() => {
                                    const wasString = typeof mediaValue === 'string';
                                    onChange(field, null);
                                    if (wasString) {
                                        onChange(removeField, true);
                                    }
                                }}
                            >
                                <IconX size={14} />
                            </ActionIcon>
                        </Tooltip>
                    </Group>
                </Box>
            )}
        </Stack>
    );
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
                        <CoverField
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
                        <CoverField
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
                    label={t('input.labels.galleryPhotos')}
                    description={t('input.helptexts.galleryPhotos')}
                    error={errors.photos}
                />

                {existingPhotos.length > 0 && (
                    <Stack gap="xs">
                        <Text size="sm" fw={500}>
                            {t('templeGallery.existingPhotos')} ({existingPhotos.length})
                        </Text>
                        <SimpleGrid cols={{ base: 2, sm: 4, md: 6 }} spacing="xs">
                            {existingPhotos.map((photo) => {
                                const removed = value.removed_item_ids.includes(photo.id);

                                return (
                                    <Box
                                        key={photo.id}
                                        className={`relative overflow-hidden rounded-lg border p-1 ${removed ? 'border-red-400 opacity-50' : 'border-slate-200 dark:border-slate-700'}`}
                                    >
                                        <Image
                                            src={photo.url || resolveExistingUrl(photo.file_path)}
                                            alt={photo.title || 'Photo'}
                                            h={90}
                                            radius="sm"
                                            fit="cover"
                                        />
                                        <Group justify="space-between" align="center" mt={4}>
                                            {removed ? (
                                                <Badge size="xs" color="red" variant="light">
                                                    {t('templeGallery.markedForRemoval')}
                                                </Badge>
                                            ) : (
                                                <Text size="xs" c="dimmed" truncate className="max-w-[70%]">
                                                    {photo.title || `#${photo.id}`}
                                                </Text>
                                            )}
                                            <ActionIcon
                                                size="xs"
                                                variant="light"
                                                color={removed ? 'gray' : 'red'}
                                                aria-label={t('actions.delete')}
                                                onClick={() => toggleRemoveExisting(photo.id)}
                                            >
                                                <IconX size={12} />
                                            </ActionIcon>
                                        </Group>
                                    </Box>
                                );
                            })}
                        </SimpleGrid>
                    </Stack>
                )}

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

                {existingVideos.length > 0 && (
                    <Stack gap="xs">
                        <Text size="sm" fw={500}>
                            {t('templeGallery.existingVideos')} ({existingVideos.length})
                        </Text>
                        <Stack gap="xs">
                            {existingVideos.map((video) => {
                                const removed = value.removed_item_ids.includes(video.id);

                                return (
                                    <Group
                                        key={video.id}
                                        justify="space-between"
                                        className={`rounded-lg border p-2 ${removed ? 'border-red-400 opacity-50' : 'border-slate-200 dark:border-slate-700'}`}
                                    >
                                        <Text size="sm" truncate>
                                            {video.title || video.file_path}
                                        </Text>
                                        <Group gap="xs">
                                            {removed && (
                                                <Badge size="xs" color="red" variant="light">
                                                    {t('templeGallery.markedForRemoval')}
                                                </Badge>
                                            )}
                                            <ActionIcon
                                                size="sm"
                                                variant="light"
                                                color={removed ? 'gray' : 'red'}
                                                aria-label={t('actions.delete')}
                                                onClick={() => toggleRemoveExisting(video.id)}
                                            >
                                                <IconX size={14} />
                                            </ActionIcon>
                                        </Group>
                                    </Group>
                                );
                            })}
                        </Stack>
                    </Stack>
                )}
            </Stack>
        </SectionCard>
    );
}
