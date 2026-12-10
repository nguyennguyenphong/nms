import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    RetreatFormChange,
    RetreatFormData,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface RetreatMediaSectionProps {
    value: RetreatFormData;
    errors?: Partial<Record<keyof RetreatFormData, string>>;
    onChange: RetreatFormChange;
}

interface MediaFieldWithPreviewProps {
    field: 'thumbnail' | 'banner' | 'avatar';
    removeField: 'remove_thumbnail' | 'remove_banner' | 'remove_avatar';
    mediaValue: File | string | null;
    label: string;
    description: string;
    error?: string;
    onChange: RetreatFormChange;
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
        objectUrl ?? (typeof mediaValue === 'string' && mediaValue.trim() !== '' ? resolveExistingUrl(mediaValue) : null);

    return (
        <Stack gap="xs">
            <AppDropzone
                label={label}
                description={description}
                {...APP_DROPZONE_PRESETS.image}
                multiple={false}
                maxFiles={1}
                showFileList={false}
                value={mediaValue instanceof File ? [mediaValue] : []}
                error={error}
                onChange={(nextValue) => {
                    const nextFile = Array.isArray(nextValue) ? (nextValue[0] ?? null) : nextValue;
                    onChange(field, nextFile);
                    onChange(removeField, nextFile === null);
                }}
            />

            {previewUrl && (
                <Box
                    pos="relative"
                    p="xs"
                    style={{
                        border: '1px solid var(--mantine-color-default-border)',
                        borderRadius: 'var(--mantine-radius-md)',
                        backgroundColor: 'var(--mantine-color-body)',
                    }}
                >
                    <Group justify="space-between" mb={6} wrap="nowrap">
                        <Text size="xs" c="dimmed" truncate>
                            {mediaValue instanceof File ? mediaValue.name : mediaValue}
                        </Text>
                        <Tooltip label={t('actions.delete')} position="top">
                            <ActionIcon
                                variant="light"
                                color="red"
                                size="sm"
                                aria-label={t('actions.delete')}
                                onClick={() => {
                                    onChange(field, null);
                                    onChange(removeField, true);
                                }}
                            >
                                <IconX size={14} />
                            </ActionIcon>
                        </Tooltip>
                    </Group>
                    <Image
                        src={previewUrl}
                        alt={label}
                        radius="sm"
                        mah={200}
                        fit="contain"
                    />
                </Box>
            )}
        </Stack>
    );
}

export default function RetreatMediaSection({
    value,
    errors,
    onChange,
}: RetreatMediaSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.retreatMedia')}
            description={t('cards.retreatMediaDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldWithPreview
                            field="thumbnail"
                            removeField="remove_thumbnail"
                            mediaValue={value.thumbnail}
                            label={t('input.labels.thumbnail')}
                            description={t('input.helptexts.thumbnailEvent')}
                            error={errors?.thumbnail}
                            onChange={onChange}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldWithPreview
                            field="banner"
                            removeField="remove_banner"
                            mediaValue={value.banner}
                            label={t('input.labels.banner')}
                            description={t('input.helptexts.bannerEvent')}
                            error={errors?.banner}
                            onChange={onChange}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldWithPreview
                            field="avatar"
                            removeField="remove_avatar"
                            mediaValue={value.avatar}
                            label={t('input.labels.avatar')}
                            description={t('input.helptexts.thumbnailEvent')}
                            error={errors?.avatar}
                            onChange={onChange}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
