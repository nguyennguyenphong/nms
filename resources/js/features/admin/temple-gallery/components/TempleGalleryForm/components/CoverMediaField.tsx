import { ActionIcon, Box, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    TempleGalleryFormChange,
    TempleGalleryFormData,
} from '@/features/admin/temple-gallery/components/TempleGalleryForm/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface CoverMediaFieldProps {
    field: 'thumbnail' | 'banner';
    removeField: 'remove_thumbnail' | 'remove_banner';
    mediaValue: File | string | null;
    label: string;
    description: string;
    error?: string;
    onChange: TempleGalleryFormChange;
    clearError: (key: keyof TempleGalleryFormData) => void;
}

function resolveMediaUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function CoverMediaField({
    field,
    removeField,
    mediaValue,
    label,
    description,
    error,
    onChange,
    clearError,
}: CoverMediaFieldProps) {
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
              ? resolveMediaUrl(mediaValue)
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
