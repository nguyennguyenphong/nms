import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type {
    TempleInfoFormChange,
    TempleInfoFormData,
} from '@/features/admin/temple-info/components/TempleInfoForm/types';
import { useTranslation } from '@/shared/i18n';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import NumberField from '@/shared/ui/forms/NumberField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface TempleMediaMapSectionProps {
    value: TempleInfoFormData;
    errors: Partial<Record<keyof TempleInfoFormData, string>>;
    onChange: TempleInfoFormChange;
}

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function TempleMediaMapSection({
    value,
    errors,
    onChange,
}: TempleMediaMapSectionProps) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () => (value.logo instanceof File ? URL.createObjectURL(value.logo) : null),
        [value.logo],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        value.logo instanceof File
            ? objectUrl
            : typeof value.logo === 'string' && value.logo.trim() !== ''
              ? resolveExistingUrl(value.logo)
              : null;

    const handleClearLogo = () => {
        if (typeof value.logo === 'string') {
            onChange('remove_logo', true);
        }
        onChange('logo', null);
    };

    return (
        <SectionCard
            title={t('cards.templeMediaMap')}
            description={t('cards.templeMediaMapDescription')}
        >
            <Grid>
                <Grid.Col span={12}>
                    <Stack gap="sm">
                        <AppDropzone
                            value={value.logo instanceof File ? [value.logo] : []}
                            onChange={(files) => {
                                const nextFile = files[0] ?? null;
                                onChange('logo', nextFile);
                                if (nextFile) {
                                    onChange('remove_logo', false);
                                }
                            }}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={2 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={2 * 1024 * 1024}
                            multiple={false}
                            withAsterisk
                            label={t('templeInfo.logo')}
                            description={t('templeInfo.logoDescription')}
                            error={errors.logo}
                            showFileList={false}
                        />

                        {previewUrl && (
                            <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                <Image
                                    src={previewUrl}
                                    alt={t('templeInfo.logo')}
                                    radius="md"
                                    h={160}
                                    w="100%"
                                    fit="contain"
                                />
                                <Group justify="space-between" align="center" mt="xs" px={4}>
                                    <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                                        {value.logo instanceof File ? value.logo.name : value.logo}
                                    </Text>
                                    <Tooltip label={t('actions.delete')} position="top" withArrow>
                                        <ActionIcon
                                            variant="light"
                                            color="red"
                                            size="sm"
                                            radius="xl"
                                            aria-label={`${t('actions.delete')} ${t('templeInfo.logo')}`}
                                            onClick={handleClearLogo}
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
                    <Grid>
                        <Grid.Col span={12}>
                            <TextareaField
                                required
                                label={t('templeInfo.mapEmbedded')}
                                placeholder={t('templeInfo.mapEmbeddedPlaceholder')}
                                rows={4}
                                value={value.map_embedded}
                                error={errors.map_embedded}
                                onChange={(event) =>
                                    onChange('map_embedded', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <NumberField
                                label={t('templeInfo.mapLatitude')}
                                placeholder={t('templeInfo.mapLatitudePlaceholder')}
                                min={-90}
                                max={90}
                                decimalScale={15}
                                value={value.map_latitude}
                                error={errors.map_latitude}
                                onChange={(nextValue) =>
                                    onChange(
                                        'map_latitude',
                                        typeof nextValue === 'number' ? nextValue : '',
                                    )
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <NumberField
                                label={t('templeInfo.mapLongitude')}
                                placeholder={t('templeInfo.mapLongitudePlaceholder')}
                                min={-180}
                                max={180}
                                decimalScale={15}
                                value={value.map_longitude}
                                error={errors.map_longitude}
                                onChange={(nextValue) =>
                                    onChange(
                                        'map_longitude',
                                        typeof nextValue === 'number' ? nextValue : '',
                                    )
                                }
                            />
                        </Grid.Col>
                    </Grid>
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
