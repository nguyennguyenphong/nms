import { ActionIcon, Anchor, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type { ScriptureFormData } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface ScriptureMediaSectionProps {
    data: ScriptureFormData;
    errors: Partial<Record<keyof ScriptureFormData, string>>;
    onChange: <K extends keyof ScriptureFormData>(field: K, value: ScriptureFormData[K]) => void;
    onClearError: (field: keyof ScriptureFormData) => void;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function ScriptureMediaSection({
    data,
    errors,
    onChange,
    onClearError,
}: ScriptureMediaSectionProps) {
    const { t } = useTranslation();

    const coverObjectUrl = useMemo(
        () => (data.cover_image instanceof File ? URL.createObjectURL(data.cover_image) : null),
        [data.cover_image],
    );

    useEffect(() => {
        return () => {
            if (coverObjectUrl) {
                URL.revokeObjectURL(coverObjectUrl);
            }
        };
    }, [coverObjectUrl]);

    const coverPreviewUrl =
        data.cover_image instanceof File
            ? coverObjectUrl
            : typeof data.cover_image === 'string' && data.cover_image.trim() !== ''
              ? resolveExistingUrl(data.cover_image)
              : null;

    const handleFileSelect = (
        field: 'cover_image' | 'pdf_url' | 'epub_url',
        removeField: 'remove_cover_image' | 'remove_pdf_url' | 'remove_epub_url',
        files: File[],
    ) => {
        const nextFile = files[0] ?? null;
        onChange(field, nextFile);
        if (nextFile) {
            onChange(removeField, false);
        }
        if (errors[field]) {
            onClearError(field);
        }
    };

    const handleFileRemove = (
        field: 'cover_image' | 'pdf_url' | 'epub_url',
        removeField: 'remove_cover_image' | 'remove_pdf_url' | 'remove_epub_url',
    ) => {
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
                        <Stack gap="sm">
                            <AppDropzone
                                value={data.cover_image instanceof File ? [data.cover_image] : []}
                                onChange={(files) => handleFileSelect('cover_image', 'remove_cover_image', files)}
                                accept={APP_DROPZONE_PRESETS.image.accept}
                                maxSize={5 * 1024 * 1024}
                                maxFiles={1}
                                maxTotalSize={5 * 1024 * 1024}
                                multiple={false}
                                label={t('templeScripture.coverImage')}
                                description={t('templeScripture.coverImageHint')}
                                error={errors.cover_image}
                                showFileList={false}
                            />

                            {coverPreviewUrl && (
                                <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                    <Image
                                        src={coverPreviewUrl}
                                        alt={t('templeScripture.coverImage')}
                                        radius="md"
                                        h={180}
                                        w="100%"
                                        fit="cover"
                                    />
                                    <Group justify="space-between" align="center" mt="xs" px={4}>
                                        <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                                            {data.cover_image instanceof File
                                                ? data.cover_image.name
                                                : data.cover_image}
                                        </Text>
                                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                                            <ActionIcon
                                                variant="light"
                                                color="red"
                                                size="sm"
                                                radius="xl"
                                                aria-label={`${t('actions.delete')} ${t('templeScripture.coverImage')}`}
                                                onClick={() => handleFileRemove('cover_image', 'remove_cover_image')}
                                            >
                                                <IconX size={14} />
                                            </ActionIcon>
                                        </Tooltip>
                                    </Group>
                                </Box>
                            )}
                        </Stack>
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <Stack gap="sm">
                            <AppDropzone
                                value={data.pdf_url instanceof File ? [data.pdf_url] : []}
                                onChange={(files) => handleFileSelect('pdf_url', 'remove_pdf_url', files)}
                                accept={['application/pdf']}
                                maxSize={50 * 1024 * 1024}
                                maxFiles={1}
                                maxTotalSize={50 * 1024 * 1024}
                                multiple={false}
                                label={t('templeScripture.pdfFile')}
                                description={t('templeScripture.pdfFileHint')}
                                error={errors.pdf_url}
                            />

                            {typeof data.pdf_url === 'string' && data.pdf_url.trim() !== '' && (
                                <Box className="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                    <Group justify="space-between" align="center" px={4}>
                                        <Anchor href={resolveExistingUrl(data.pdf_url)} target="_blank" size="xs" truncate className="max-w-[85%]">
                                            {t('templeScripture.viewCurrentPdf')}
                                        </Anchor>
                                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                                            <ActionIcon
                                                variant="light"
                                                color="red"
                                                size="sm"
                                                radius="xl"
                                                aria-label={`${t('actions.delete')} ${t('templeScripture.pdfFile')}`}
                                                onClick={() => handleFileRemove('pdf_url', 'remove_pdf_url')}
                                            >
                                                <IconX size={14} />
                                            </ActionIcon>
                                        </Tooltip>
                                    </Group>
                                </Box>
                            )}
                        </Stack>
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <Stack gap="sm">
                            <AppDropzone
                                value={data.epub_url instanceof File ? [data.epub_url] : []}
                                onChange={(files) => handleFileSelect('epub_url', 'remove_epub_url', files)}
                                accept={['application/epub+zip', 'application/zip']}
                                maxSize={50 * 1024 * 1024}
                                maxFiles={1}
                                maxTotalSize={50 * 1024 * 1024}
                                multiple={false}
                                label={t('templeScripture.epubFile')}
                                description={t('templeScripture.epubFileHint')}
                                error={errors.epub_url}
                            />

                            {typeof data.epub_url === 'string' && data.epub_url.trim() !== '' && (
                                <Box className="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                    <Group justify="space-between" align="center" px={4}>
                                        <Anchor href={resolveExistingUrl(data.epub_url)} target="_blank" size="xs" truncate className="max-w-[85%]">
                                            {t('templeScripture.viewCurrentEpub')}
                                        </Anchor>
                                        <Tooltip label={t('actions.delete')} position="top" withArrow>
                                            <ActionIcon
                                                variant="light"
                                                color="red"
                                                size="sm"
                                                radius="xl"
                                                aria-label={`${t('actions.delete')} ${t('templeScripture.epubFile')}`}
                                                onClick={() => handleFileRemove('epub_url', 'remove_epub_url')}
                                            >
                                                <IconX size={14} />
                                            </ActionIcon>
                                        </Tooltip>
                                    </Group>
                                </Box>
                            )}
                        </Stack>
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
