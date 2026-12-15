import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    MonasticFormChange,
    MonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface MonasticMediaBioSectionProps {
    value: MonasticFormData;
    errors: Partial<Record<keyof MonasticFormData, string>>;
    onChange: MonasticFormChange;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function MonasticMediaBioSection({
    value,
    errors,
    onChange,
}: MonasticMediaBioSectionProps) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () => (value.avatar instanceof File ? URL.createObjectURL(value.avatar) : null),
        [value.avatar],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        value.avatar instanceof File
            ? objectUrl
            : typeof value.avatar === 'string' && value.avatar.trim() !== ''
              ? resolveExistingUrl(value.avatar)
              : null;

    const handleClearAvatar = () => {
        if (typeof value.avatar === 'string') {
            onChange('remove_avatar', true);
        }
        onChange('avatar', null);
    };

    return (
        <SectionCard
            title={t('cards.monasticMediaBio')}
            description={t('cards.monasticMediaBioDescription')}
        >
            <Grid>
                <Grid.Col span={12}>
                    <Stack gap="sm">
                        <AppDropzone
                            value={value.avatar instanceof File ? [value.avatar] : []}
                            onChange={(files) => {
                                const nextFile = files[0] ?? null;
                                onChange('avatar', nextFile);
                                if (nextFile) {
                                    onChange('remove_avatar', false);
                                }
                            }}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={2 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={2 * 1024 * 1024}
                            multiple={false}
                            label={t('monastic.avatar')}
                            description={t('monastic.avatarDescription')}
                            error={errors.avatar}
                            showFileList={false}
                        />

                        {previewUrl && (
                            <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                <Image
                                    src={previewUrl}
                                    alt={t('monastic.avatar')}
                                    radius="md"
                                    h={180}
                                    w="100%"
                                    fit="cover"
                                />
                                <Group justify="space-between" align="center" mt="xs" px={4}>
                                    <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                                        {value.avatar instanceof File
                                            ? value.avatar.name
                                            : value.avatar}
                                    </Text>
                                    <Tooltip label={t('actions.delete')} position="top" withArrow>
                                        <ActionIcon
                                            variant="light"
                                            color="red"
                                            size="sm"
                                            radius="xl"
                                            aria-label={`${t('actions.delete')} ${t('monastic.avatar')}`}
                                            onClick={handleClearAvatar}
                                        >
                                            <IconX size={14} />
                                        </ActionIcon>
                                    </Tooltip>
                                </Group>
                            </Box>
                        )}
                    </Stack>
                </Grid.Col>

                <Grid.Col span={12}>
                    <TinyMCEEditor
                        label={t('monastic.biography')}
                        placeholder={t('monastic.biographyPlaceholder')}
                        value={value.biography}
                        onChange={(nextValue) => onChange('biography', nextValue)}
                        error={errors.biography}
                        toolbar="full"
                        minHeight={380}
                        uploadContext="monastics"
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
