import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    TempleEventFormChange,
    TempleEventFormData,
} from '@/features/admin/temple-event/components/TempleEventForm/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface EventMediaSectionProps {
    value: TempleEventFormData;
    errors?: Partial<Record<keyof TempleEventFormData, string>>;
    onChange: TempleEventFormChange;
}

interface MediaFieldWithPreviewProps {
    field: 'thumbnail' | 'banner';
    removeField: 'remove_thumbnail' | 'remove_banner';
    mediaValue: File | string | null;
    label: string;
    description: string;
    error?: string;
    onChange: TempleEventFormChange;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

function MediaFieldWithPreview({
    field,
    removeField,
    mediaValue,
    label,
    description,
    error,
    onChange,
}: MediaFieldWithPreviewProps) {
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

    const handleClear = () => {
        onChange(field, null);
        if (typeof mediaValue === 'string') {
            onChange(removeField, true);
        }
    };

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
                        h={180}
                        w="100%"
                        fit="cover"
                    />
                    <Group justify="space-between" align="center" mt="xs" px={4}>
                        <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                            {mediaValue instanceof File
                                ? mediaValue.name
                                : mediaValue}
                        </Text>
                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                            <ActionIcon
                                variant="light"
                                color="red"
                                size="sm"
                                radius="xl"
                                aria-label={`${t('actions.delete')} ${label}`}
                                onClick={handleClear}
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

export default function EventMediaSection({
    value,
    errors = {},
    onChange,
}: EventMediaSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard title={t('cards.eventMedia')} description={t('cards.eventMediaDescription')}>
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <MediaFieldWithPreview
                            field="thumbnail"
                            removeField="remove_thumbnail"
                            mediaValue={value.thumbnail}
                            label={t('input.labels.thumbnail')}
                            description={t('input.helptexts.thumbnailEvent')}
                            error={errors.thumbnail}
                            onChange={onChange}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <MediaFieldWithPreview
                            field="banner"
                            removeField="remove_banner"
                            mediaValue={value.banner}
                            label={t('input.labels.banner')}
                            description={t('input.helptexts.bannerEvent')}
                            error={errors.banner}
                            onChange={onChange}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
