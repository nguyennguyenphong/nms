import { Anchor, Box, Grid, Group, Image, Stack } from '@mantine/core';
import { useEffect, useMemo } from 'react';

import type { ScriptureFormData } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

interface ScriptureMediaSectionProps {
    data: ScriptureFormData;
    errors: Partial<Record<keyof ScriptureFormData, string>>;
    onChange: <K extends keyof ScriptureFormData>(field: K, value: ScriptureFormData[K]) => void;
    onClearError: (field: keyof ScriptureFormData) => void;
}

type MediaField = 'cover_image' | 'pdf_url' | 'epub_url';
type RemoveMediaField = 'remove_cover_image' | 'remove_pdf_url' | 'remove_epub_url';

interface MediaFieldItemProps {
    field: MediaField;
    removeField: RemoveMediaField;
    value: File | string | null;
    accept: readonly string[];
    maxSize: number;
    label: string;
    description: string;
    error?: string;
    isImage?: boolean;
    existingFileLabel?: string;
    onSelect: (field: MediaField, removeField: RemoveMediaField, files: File[]) => void;
    onRemove: (field: MediaField, removeField: RemoveMediaField) => void;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

function MediaFieldItem({
    field,
    removeField,
    value,
    accept,
    maxSize,
    label,
    description,
    error,
    isImage = false,
    existingFileLabel,
    onSelect,
    onRemove,
}: MediaFieldItemProps) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () => (isImage && value instanceof File ? URL.createObjectURL(value) : null),
        [isImage, value],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const existingUrl = typeof value === 'string' && value.trim() !== '' ? resolveExistingUrl(value) : null;
    const previewUrl = isImage ? (value instanceof File ? objectUrl : existingUrl) : null;

    return (
        <Stack gap="sm">
            <AppDropzone
                value={value instanceof File ? [value] : []}
                onChange={(files) => onSelect(field, removeField, files)}
                accept={[...accept]}
                maxSize={maxSize}
                maxFiles={1}
                maxTotalSize={maxSize}
                multiple={false}
                label={label}
                description={description}
                error={error}
                showFileList={!isImage}
            />

            {(previewUrl || (!isImage && existingUrl)) && (
                <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                    {previewUrl && (
                        <Image
                            src={previewUrl}
                            alt={label}
                            radius="md"
                            h={180}
                            w="100%"
                            fit="cover"
                        />
                    )}

                    <Group justify="space-between" align="center" mt={previewUrl ? 'xs' : 0} px={4}>
                        {isImage ? (
                            <AppText variant="muted" truncate className="max-w-[85%]">
                                {value instanceof File ? value.name : value}
                            </AppText>
                        ) : (
                            <Anchor href={existingUrl!} target="_blank" size="xs" truncate className="max-w-[85%]">
                                {existingFileLabel}
                            </Anchor>
                        )}

                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                size="sm"
                                radius="xl"
                                aria-label={`${t('actions.delete')} ${label}`}
                                onClick={() => onRemove(field, removeField)}
                            >
                                <Icon name="circleX" size={14} />
                            </AppActionIcon>
                        </Tooltip>
                    </Group>
                </Box>
            )}
        </Stack>
    );
}

export default function ScriptureMediaSection({
    data,
    errors,
    onChange,
    onClearError,
}: ScriptureMediaSectionProps) {
    const { t } = useTranslation();

    const handleFileSelect = (field: MediaField, removeField: RemoveMediaField, files: File[]) => {
        const nextFile = files[0] ?? null;
        onChange(field, nextFile);
        if (nextFile) {
            onChange(removeField, false);
        }
        if (errors[field]) {
            onClearError(field);
        }
    };

    const handleFileRemove = (field: MediaField, removeField: RemoveMediaField) => {
        const hadExisting = typeof data[field] === 'string';
        onChange(field, null);
        if (hadExisting) {
            onChange(removeField, true);
        }
    };

    return (
        <SectionCard
            title={t('templeScripture.formMediaTitle')}
            description={t('templeScripture.formMediaDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldItem
                            field="cover_image"
                            removeField="remove_cover_image"
                            value={data.cover_image}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={5 * 1024 * 1024}
                            label={t('templeScripture.coverImage')}
                            description={t('templeScripture.coverImageHint')}
                            error={errors.cover_image}
                            isImage
                            onSelect={handleFileSelect}
                            onRemove={handleFileRemove}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldItem
                            field="pdf_url"
                            removeField="remove_pdf_url"
                            value={data.pdf_url}
                            accept={['application/pdf']}
                            maxSize={50 * 1024 * 1024}
                            label={t('templeScripture.pdfFile')}
                            description={t('templeScripture.pdfFileHint')}
                            error={errors.pdf_url}
                            existingFileLabel={t('templeScripture.viewCurrentPdf')}
                            onSelect={handleFileSelect}
                            onRemove={handleFileRemove}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <MediaFieldItem
                            field="epub_url"
                            removeField="remove_epub_url"
                            value={data.epub_url}
                            accept={['application/epub+zip', 'application/zip']}
                            maxSize={50 * 1024 * 1024}
                            label={t('templeScripture.epubFile')}
                            description={t('templeScripture.epubFileHint')}
                            error={errors.epub_url}
                            existingFileLabel={t('templeScripture.viewCurrentEpub')}
                            onSelect={handleFileSelect}
                            onRemove={handleFileRemove}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
