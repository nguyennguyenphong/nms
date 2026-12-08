import { ActionIcon, Box, FileInput, Grid, Group, Image, Stack, Text } from '@mantine/core';
import type { InertiaFormProps } from '@inertiajs/react';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import type { SelectOption } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import SelectField from '@/shared/ui/forms/SelectField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface DharmaVoiceMediaSectionProps {
    form: InertiaFormProps<DharmaVoiceFormData>;
    mediaTypes: SelectOption[];
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function DharmaVoiceMediaSection({
    form,
    mediaTypes,
}: DharmaVoiceMediaSectionProps) {
    const { t } = useTranslation();
    const thumbnailValue = form.data.thumbnail;

    const previewUrl = useMemo(() => {
        if (thumbnailValue instanceof File) {
            return URL.createObjectURL(thumbnailValue);
        }

        if (typeof thumbnailValue === 'string' && thumbnailValue.trim() !== '') {
            return resolveExistingUrl(thumbnailValue);
        }

        return null;
    }, [thumbnailValue]);

    useEffect(() => {
        return () => {
            if (previewUrl && previewUrl.startsWith('blob:')) {
                URL.revokeObjectURL(previewUrl);
            }
        };
    }, [previewUrl]);

    return (
        <SectionCard
            title={t('cards.dharmaVoiceMedia')}
            description={t('cards.dharmaVoiceMediaDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <SelectField
                            label={t('input.labels.dharmaVoiceType')}
                            placeholder={t('input.placeholders.dharmaVoiceType')}
                            required
                            data={mediaTypes}
                            value={form.data.type}
                            error={form.errors.type}
                            onChange={(value) => {
                                form.setData('type', value ?? 'video');
                                if (form.errors.type) {
                                    form.clearErrors('type');
                                }
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 8 }}>
                        <TextField
                            label={t('input.labels.mediaUrl')}
                            placeholder={t('input.placeholders.mediaUrl')}
                            maxLength={500}
                            value={form.data.media_url}
                            error={form.errors.media_url}
                            onChange={(event) => {
                                form.setData('media_url', event.currentTarget.value);
                                if (form.errors.media_url) {
                                    form.clearErrors('media_url');
                                }
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <FileInput
                            label={t('input.labels.mediaFile')}
                            value={form.data.media_file}
                            error={form.errors.media_file}
                            accept=".mp3,.wav,.ogg,.m4a,.mp4,.webm,.aac,.pdf"
                            clearable
                            onChange={(file) => {
                                form.setData('media_file', file);
                                form.setData('remove_media_file', file === null && Boolean(form.data.media_url));
                                if (form.errors.media_file) {
                                    form.clearErrors('media_file');
                                }
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <AppDropzone
                            label={t('input.labels.thumbnail')}
                            description={t('input.helptexts.thumbnailEvent')}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={APP_DROPZONE_PRESETS.image.maxSize}
                            maxFiles={1}
                            value={thumbnailValue instanceof File ? [thumbnailValue] : []}
                            error={form.errors.thumbnail}
                            onDrop={(files) => {
                                const file = files[0] ?? null;
                                form.setData('thumbnail', file);
                                form.setData('remove_thumbnail', false);
                                if (form.errors.thumbnail) {
                                    form.clearErrors('thumbnail');
                                }
                            }}
                        />
                        {previewUrl && (
                            <Group mt="xs" gap="sm" align="center">
                                <Box pos="relative" w={120}>
                                    <Image
                                        src={previewUrl}
                                        alt={form.data.title || 'Thumbnail'}
                                        radius="sm"
                                        h={80}
                                        fit="cover"
                                    />
                                    <Tooltip label={t('actions.delete')}>
                                        <ActionIcon
                                            size="xs"
                                            color="red"
                                            variant="filled"
                                            pos="absolute"
                                            top={4}
                                            right={4}
                                            onClick={() => {
                                                form.setData('thumbnail', null);
                                                form.setData('remove_thumbnail', true);
                                            }}
                                        >
                                            <IconX size={12} />
                                        </ActionIcon>
                                    </Tooltip>
                                </Box>
                                <Text size="xs" c="dimmed">
                                    {thumbnailValue instanceof File ? thumbnailValue.name : String(thumbnailValue)}
                                </Text>
                            </Group>
                        )}
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
