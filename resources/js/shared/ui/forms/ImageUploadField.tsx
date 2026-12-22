import { Box, Image, Text } from '@mantine/core';
import { useEffect, useMemo } from 'react';

import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import AppDropzone, {
    APP_DROPZONE_PRESETS,
} from '@/shared/ui/forms/AppDropzone';
import { Icon } from '@/shared/ui/icons/Icon';
import AppGroup from '@/shared/ui/layout/AppGroup';
import AppStack from '@/shared/ui/layout/AppStack';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface ImageUploadFieldProps {
    value: File | string | null;
    label: string;
    description?: string;
    error?: string;
    maxSize?: number;
    previewHeight?: number;
    onChange: (file: File | null) => void;
    onRemoveExisting?: () => void;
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

export default function ImageUploadField({
    value,
    label,
    description,
    error,
    maxSize = 5 * 1024 * 1024,
    previewHeight = 180,
    onChange,
    onRemoveExisting,
}: ImageUploadFieldProps) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () => (value instanceof File ? URL.createObjectURL(value) : null),
        [value],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        value instanceof File
            ? objectUrl
            : typeof value === 'string' && value.trim() !== ''
              ? resolveExistingUrl(value)
              : null;

    const handleClear = () => {
        onChange(null);
        if (typeof value === 'string') {
            onRemoveExisting?.();
        }
    };

    return (
        <AppStack gap="sm">
            <AppDropzone
                value={value instanceof File ? [value] : []}
                onChange={(files) => {
                    const nextFile = files[0] ?? null;
                    onChange(nextFile);
                }}
                accept={APP_DROPZONE_PRESETS.image.accept}
                maxSize={maxSize}
                maxFiles={1}
                maxTotalSize={maxSize}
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
                        h={previewHeight}
                        w="100%"
                        fit="cover"
                    />
                    <AppGroup
                        justify="space-between"
                        align="center"
                        mt="xs"
                        px={4}
                    >
                        <Text
                            size="xs"
                            c="dimmed"
                            truncate
                            className="max-w-[85%]"
                        >
                            {value instanceof File ? value.name : value}
                        </Text>
                        <Tooltip
                            label={t('actions.delete')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                color="red"
                                size="sm"
                                radius="xl"
                                aria-label={`${t('actions.delete')} ${label}`}
                                onClick={handleClear}
                            >
                                <Icon name="x" size={14} />
                            </AppActionIcon>
                        </Tooltip>
                    </AppGroup>
                </Box>
            )}
        </AppStack>
    );
}
