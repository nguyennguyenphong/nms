import { ActionIcon, Box, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import { useEffect, useMemo } from 'react';

import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import type { SelectOption } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    ColorField,
    NumberField,
    SectionCard,
    SelectField,
    SwitchField,
    TextField,
} from '@/shared/ui';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import Tooltip from '@/shared/ui/overlays/Tooltip';

function resolveExistingUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

interface HeroStyleSectionProps {
    data: TempleHeroFormValues;
    errors: Partial<Record<keyof TempleHeroFormValues, string>>;
    sourceTypeOptions: SelectOption[];
    isMarquee: boolean;
    isCarousel: boolean;
    onChange: <K extends keyof TempleHeroFormValues>(
        key: K,
        value: TempleHeroFormValues[K],
    ) => void;
}

export default function HeroStyleSection({
    data,
    errors,
    sourceTypeOptions,
    isMarquee,
    isCarousel,
    onChange,
}: HeroStyleSectionProps) {
    const { t } = useTranslation();

    const objectUrl = useMemo(
        () =>
            data.background_image instanceof File
                ? URL.createObjectURL(data.background_image)
                : null,
        [data.background_image],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        data.background_image instanceof File
            ? objectUrl
            : typeof data.background_image === 'string' &&
                data.background_image.trim() !== ''
              ? resolveExistingUrl(data.background_image)
              : null;

    const handleClearImage = () => {
        onChange('background_image', null);
        if (typeof data.background_image === 'string') {
            onChange('remove_background_image', true);
        }
    };

    return (
        <SectionCard
            title={t('cards.templeHeroStyleTitle')}
            description={t('cards.templeHeroStyleDescription')}
        >
            <Stack gap="md">
                <AppGrid>
                <AppGrid.Col span={12}>
                    <Stack gap="sm">
                        <AppDropzone
                            value={
                                data.background_image instanceof File
                                    ? [data.background_image]
                                    : []
                            }
                            onChange={(files) => {
                                const nextFile = files[0] ?? null;
                                onChange('background_image', nextFile);
                                if (nextFile) {
                                    onChange('remove_background_image', false);
                                }
                            }}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={5 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={5 * 1024 * 1024}
                            multiple={false}
                            label={t('templeHeroes.backgroundImage')}
                            description={t('templeHeroes.backgroundImagePlaceholder')}
                            error={errors.background_image}
                            showFileList={false}
                        />

                        {previewUrl && (
                            <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                <Image
                                    src={previewUrl}
                                    alt={t('templeHeroes.backgroundImage')}
                                    radius="md"
                                    h={180}
                                    w="100%"
                                    fit="cover"
                                />
                                <Group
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
                                        {data.background_image instanceof File
                                            ? data.background_image.name
                                            : data.background_image}
                                    </Text>
                                    <Tooltip
                                        label={t('actions.delete')}
                                        position="top"
                                        withArrow
                                    >
                                        <ActionIcon
                                            variant="light"
                                            color="red"
                                            size="sm"
                                            radius="xl"
                                            aria-label={`${t('actions.delete')} ${t('templeHeroes.backgroundImage')}`}
                                            onClick={handleClearImage}
                                        >
                                            <IconX size={14} />
                                        </ActionIcon>
                                    </Tooltip>
                                </Group>
                            </Box>
                        )}
                    </Stack>
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <ColorField
                        label={t('templeHeroes.backgroundColor')}
                        placeholder={t('templeHeroes.backgroundColorPlaceholder')}
                        swatches={[
                            '#7c2d12',
                            '#b45309',
                            '#1f2937',
                            '#0f766e',
                            '#1e3a8a',
                            '#581c87',
                            '#000000',
                        ]}
                        value={data.background_color}
                        error={errors.background_color}
                        onChange={(value) =>
                            onChange('background_color', value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <ColorField
                        label={t('templeHeroes.textColor')}
                        placeholder={t('templeHeroes.textColorPlaceholder')}
                        swatches={[
                            '#ffffff',
                            '#fef3c7',
                            '#1c1917',
                            '#7c2d12',
                            '#000000',
                        ]}
                        value={data.text_color}
                        error={errors.text_color}
                        onChange={(value) => onChange('text_color', value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('templeHeroes.ctaText')}
                        placeholder={t('templeHeroes.ctaTextPlaceholder')}
                        value={data.cta_text}
                        error={errors.cta_text}
                        onChange={(e) =>
                            onChange('cta_text', e.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('templeHeroes.ctaLink')}
                        placeholder={t('templeHeroes.ctaLinkPlaceholder')}
                        value={data.cta_link}
                        error={errors.cta_link}
                        onChange={(e) =>
                            onChange('cta_link', e.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label={t('templeHeroes.overlayOpacity')}
                        placeholder={t('templeHeroes.overlayOpacityPlaceholder')}
                        min={0}
                        max={95}
                        value={data.overlay_opacity}
                        error={errors.overlay_opacity}
                        onChange={(v) =>
                            onChange('overlay_opacity', Number(v || 0))
                        }
                    />
                </AppGrid.Col>
                {isMarquee && (
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            label={t('templeHeroes.marqueeSpeed')}
                            placeholder={t('templeHeroes.marqueeSpeedPlaceholder')}
                            min={5}
                            max={120}
                            value={data.marquee_speed}
                            error={errors.marquee_speed}
                            onChange={(v) =>
                                onChange('marquee_speed', Number(v || 30))
                            }
                        />
                    </AppGrid.Col>
                )}
                {isCarousel && (
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            label={t('templeHeroes.autoplayInterval')}
                            placeholder={t('templeHeroes.autoplayIntervalPlaceholder')}
                            min={1500}
                            max={20000}
                            step={500}
                            value={data.autoplay_interval}
                            error={errors.autoplay_interval}
                            onChange={(v) =>
                                onChange('autoplay_interval', Number(v || 5000))
                            }
                        />
                    </AppGrid.Col>
                )}
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('templeHeroes.sourceTypeLabel')}
                        placeholder={t('templeHeroes.sourceTypePlaceholder')}
                        data={sourceTypeOptions}
                        value={data.source_type}
                        error={errors.source_type}
                        onChange={(v) =>
                            onChange('source_type', v ?? 'manual')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label={t('templeHeroes.sourceLimit')}
                        placeholder={t('templeHeroes.sourceLimitPlaceholder')}
                        min={1}
                        max={20}
                        value={data.source_limit}
                        error={errors.source_limit}
                        onChange={(v) =>
                            onChange('source_limit', Number(v || 5))
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label={t('templeHeroes.displayOrder')}
                        placeholder={t('templeHeroes.displayOrderPlaceholder')}
                        min={0}
                        max={9999}
                        value={data.display_order}
                        error={errors.display_order}
                        onChange={(v) =>
                            onChange('display_order', Number(v || 0))
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <SwitchField
                        label={t('templeHeroes.isActive')}
                        description={t('input.helptexts.active')}
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(e) =>
                            onChange('is_active', e.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
            </Stack>
        </SectionCard>
    );
}
