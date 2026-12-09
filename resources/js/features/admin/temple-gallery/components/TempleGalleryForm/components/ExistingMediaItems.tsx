import { ActionIcon, Badge, Box, Group, Image, SimpleGrid, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';

import type { GalleryMediaItem } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';

interface ExistingMediaItemsProps {
    photos?: GalleryMediaItem[];
    videos?: GalleryMediaItem[];
    removedIds: number[];
    onToggleRemove: (id: number) => void;
}

function resolveItemUrl(item: GalleryMediaItem): string {
    if (item.url) {
        return item.url;
    }

    return item.file_path.startsWith('/') ? item.file_path : `/${item.file_path}`;
}

export default function ExistingMediaItems({
    photos = [],
    videos = [],
    removedIds,
    onToggleRemove,
}: ExistingMediaItemsProps) {
    const { t } = useTranslation();

    return (
        <>
            {photos.length > 0 && (
                <Stack gap="xs">
                    <Text size="sm" fw={500}>
                        {t('templeGallery.existingPhotos')} ({photos.length})
                    </Text>
                    <SimpleGrid cols={{ base: 2, sm: 4, md: 6 }} spacing="xs">
                        {photos.map((photo) => {
                            const removed = removedIds.includes(photo.id);

                            return (
                                <Box
                                    key={photo.id}
                                    className={`relative overflow-hidden rounded-lg border p-1 ${removed ? 'border-red-400 opacity-50' : 'border-slate-200 dark:border-slate-700'}`}
                                >
                                    <Image
                                        src={resolveItemUrl(photo)}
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
                                            onClick={() => onToggleRemove(photo.id)}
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

            {videos.length > 0 && (
                <Stack gap="xs">
                    <Text size="sm" fw={500}>
                        {t('templeGallery.existingVideos')} ({videos.length})
                    </Text>
                    <Stack gap="xs">
                        {videos.map((video) => {
                            const removed = removedIds.includes(video.id);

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
                                            onClick={() => onToggleRemove(video.id)}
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
        </>
    );
}
