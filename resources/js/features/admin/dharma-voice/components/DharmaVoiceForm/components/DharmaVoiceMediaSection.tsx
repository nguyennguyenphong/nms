import {
    ActionIcon,
    Anchor,
    Box,
    FileInput,
    Grid,
    Group,
    Image,
    Stack,
    Text,
} from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import type { SelectOption } from '@/features/admin/dharma-voice/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, {
    APP_DROPZONE_PRESETS,
} from '@/shared/ui/forms/AppDropzone';
import SelectField from '@/shared/ui/forms/SelectField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface DharmaVoiceMediaSectionProps {
    form: ValidatedInertiaFormReturn<DharmaVoiceFormData>;
    mediaTypes: SelectOption[];
}

function resolveExistingUrl(path: string): string {
    if (
        path.startsWith('http://') ||
        path.startsWith('https://') ||
        path.startsWith('/')
    ) {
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

    const isMediaBased =
        form.data.type === 'video' || form.data.type === 'audio';
    const isTextType = form.data.type === 'text';
    const acceptedMediaExtensions = isTextType
        ? '.pdf'
        : form.data.type === 'video'
          ? '.mp4,.webm'
          : '.mp3,.wav,.ogg,.m4a,.aac';
    const hasStoredMediaFile =
        typeof form.data.media_url === 'string' &&
        form.data.media_url.startsWith('storage/') &&
        !form.data.remove_media_file &&
        form.data.media_file === null;

    return (
        <SectionCard
            title={t('cards.dharmaVoiceMedia')}
            description={t('cards.dharmaVoiceMediaDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: isMediaBased ? 4 : 12 }}>
                        <SelectField
                            label={t('input.labels.dharmaVoiceType')}
                            placeholder={t(
                                'input.placeholders.dharmaVoiceType',
                            )}
                            required
                            data={mediaTypes}
                            value={form.data.type}
                            error={form.errors.type}
                            onChange={(value) => {
                                const nextType = value ?? 'video';
                                form.setField('type', nextType);
                                if (nextType === 'text') {
                                    form.setField('media_url', '');
                                    form.setField('media_file', null);
                                    form.setField('remove_media_file', true);
                                    form.setField('duration', '');
                                    form.clearErrors(
                                        'media_url',
                                        'media_file',
                                        'duration',
                                    );
                                    form.clearClientErrors(
                                        'media_url',
                                        'media_file',
                                        'duration',
                                    );
                                }
                            }}
                        />
                    </Grid.Col>
                    {isMediaBased && (
                        <Grid.Col span={{ base: 12, md: 8 }}>
                            <TextField
                                label={t('input.labels.mediaUrl')}
                                placeholder={t('input.placeholders.mediaUrl')}
                                maxLength={500}
                                value={form.data.media_url}
                                error={form.errors.media_url}
                                onChange={(event) =>
                                    form.setField(
                                        'media_url',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </Grid.Col>
                    )}
                    <Grid.Col span={12}>
                        <FileInput
                            label={t('input.labels.mediaFile')}
                            placeholder={acceptedMediaExtensions}
                            value={form.data.media_file}
                            error={form.errors.media_file}
                            accept={acceptedMediaExtensions}
                            clearable
                            onChange={(file) => {
                                form.setField('media_file', file);
                                form.setField(
                                    'remove_media_file',
                                    file === null &&
                                        Boolean(form.data.media_url),
                                );
                            }}
                        />
                        {hasStoredMediaFile && (
                            <Group mt="xs" gap="xs" align="center">
                                <Anchor
                                    href={resolveExistingUrl(
                                        form.data.media_url,
                                    )}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    size="xs"
                                >
                                    {form.data.media_url}
                                </Anchor>
                                <Tooltip label={t('actions.delete')}>
                                    <ActionIcon
                                        size="xs"
                                        color="red"
                                        variant="light"
                                        onClick={() => {
                                            form.setField('media_url', '');
                                            form.setField(
                                                'remove_media_file',
                                                true,
                                            );
                                        }}
                                    >
                                        <IconX size={12} />
                                    </ActionIcon>
                                </Tooltip>
                            </Group>
                        )}
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <AppDropzone
                            label={t('input.labels.thumbnail')}
                            description={t('input.helptexts.thumbnailEvent')}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={APP_DROPZONE_PRESETS.image.maxSize}
                            maxFiles={1}
                            multiple={false}
                            showFileList={false}
                            value={
                                thumbnailValue instanceof File
                                    ? [thumbnailValue]
                                    : []
                            }
                            error={form.errors.thumbnail}
                            onChange={(files) => {
                                const file = files[0] ?? null;
                                form.setField('thumbnail', file);
                                if (file) {
                                    form.setField('remove_thumbnail', false);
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
                                                form.setField(
                                                    'thumbnail',
                                                    null,
                                                );
                                                form.setField(
                                                    'remove_thumbnail',
                                                    true,
                                                );
                                            }}
                                        >
                                            <IconX size={12} />
                                        </ActionIcon>
                                    </Tooltip>
                                </Box>
                                <Text size="xs" c="dimmed">
                                    {thumbnailValue instanceof File
                                        ? thumbnailValue.name
                                        : String(thumbnailValue)}
                                </Text>
                            </Group>
                        )}
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
