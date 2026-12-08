import { ActionIcon, Badge, Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';
import { useEffect, useMemo } from 'react';

import { useCategoryForm } from '@/features/admin/temple-gallery-category/hooks';
import type { CategoryFormProps } from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import Tooltip from '@/shared/ui/overlays/Tooltip';

function resolveCoverUrl(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function CategoryForm({
    item,
    parentCategories,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CategoryFormProps) {
    const { t } = useTranslation();
    const form = useCategoryForm(item);

    const objectUrl = useMemo(
        () =>
            form.data.cover_image instanceof File
                ? URL.createObjectURL(form.data.cover_image)
                : null,
        [form.data.cover_image],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    const previewUrl =
        form.data.cover_image instanceof File
            ? objectUrl
            : typeof form.data.cover_image === 'string' &&
                form.data.cover_image.trim() !== ''
              ? resolveCoverUrl(form.data.cover_image)
              : null;

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, {
            preserveScroll: true,
            forceFormData: true,
        });
    }

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <SectionCard
                    title={t('cards.templeGalleryCategoryFormTitle')}
                    description={t('cards.templeGalleryCategoryFormDescription')}
                    padding="md"
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 8 }}>
                            <TextField
                                label={t('input.labels.templeGalleryCategoryName')}
                                placeholder={t('input.placeholders.templeGalleryCategoryName')}
                                required
                                autoFocus
                                minLength={5}
                                maxLength={255}
                                value={form.data.gallery_category_name}
                                error={form.errors.gallery_category_name}
                                onChange={(event) => {
                                    form.setData('gallery_category_name', event.currentTarget.value);
                                    if (form.errors.gallery_category_name) {
                                        form.clearErrors('gallery_category_name');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label={t('input.labels.displayOrder')}
                                placeholder={t('input.placeholders.displayOrder')}
                                min={1}
                                max={9998}
                                value={form.data.display_order}
                                error={form.errors.display_order}
                                onChange={(value) => {
                                    form.setData('display_order', value === '' ? '' : String(value));
                                    if (form.errors.display_order) {
                                        form.clearErrors('display_order');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <AppCombobox
                                label={t('input.labels.parentGalleryCategory')}
                                placeholder={t('input.placeholders.parentGalleryCategory')}
                                data={[...parentCategories]
                                    .sort((a, b) => {
                                        const aRootId = a.parent_id ?? a.id;
                                        const bRootId = b.parent_id ?? b.id;
                                        if (aRootId !== bRootId) {
                                            return aRootId - bRootId;
                                        }
                                        return a.depth_level - b.depth_level || a.id - b.id;
                                    })
                                    .map((cat) => {
                                        const levelLabel = t('templeGalleryCategory.levelBadge', {
                                            level: cat.depth_level,
                                        });
                                        const label =
                                            cat.depth_level > 1 && cat.parent_name
                                                ? `[${levelLabel}] ${cat.parent_name} › ${cat.gallery_category_name}`
                                                : `[${levelLabel}] ${cat.gallery_category_name}`;

                                        return {
                                            value: String(cat.id),
                                            label,
                                            description: cat.parent_name
                                                ? `${t('templeGalleryCategory.parentCategory')}: ${cat.parent_name}`
                                                : undefined,
                                            rightSection: (
                                                <Badge
                                                    size="xs"
                                                    variant="light"
                                                    color={cat.depth_level === 1 ? 'blue' : 'teal'}
                                                >
                                                    {levelLabel}
                                                </Badge>
                                            ),
                                        };
                                    })}
                                value={form.data.parent_id || null}
                                error={form.errors.parent_id}
                                onChange={(nextValue) => {
                                    form.setData('parent_id', nextValue ?? '');
                                    if (form.errors.parent_id) {
                                        form.clearErrors('parent_id');
                                    }
                                }}
                                searchable
                                clearable
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextField
                                label={t('input.labels.slug')}
                                placeholder={t('input.placeholders.slug')}
                                maxLength={255}
                                value={form.data.slug}
                                error={form.errors.slug}
                                description={t('input.helptexts.slug')}
                                onChange={(event) => {
                                    form.setData('slug', event.currentTarget.value);
                                    if (form.errors.slug) {
                                        form.clearErrors('slug');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextareaField
                                label={t('input.labels.description')}
                                placeholder={t('input.placeholders.description')}
                                value={form.data.description}
                                error={form.errors.description}
                                maxLength={2000}
                                onChange={(event) => {
                                    form.setData('description', event.currentTarget.value);
                                    if (form.errors.description) {
                                        form.clearErrors('description');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <Stack gap="sm">
                                <AppDropzone
                                    value={
                                        form.data.cover_image instanceof File
                                            ? [form.data.cover_image]
                                            : []
                                    }
                                    onChange={(files) => {
                                        const nextFile = files[0] ?? null;
                                        form.setData('cover_image', nextFile);
                                        if (nextFile) {
                                            form.setData('remove_cover_image', false);
                                        }
                                    }}
                                    accept={APP_DROPZONE_PRESETS.image.accept}
                                    maxSize={5 * 1024 * 1024}
                                    maxFiles={1}
                                    maxTotalSize={5 * 1024 * 1024}
                                    multiple={false}
                                    label={t('input.labels.coverImage')}
                                    description={t('input.helptexts.coverImage')}
                                    error={form.errors.cover_image}
                                    showFileList={false}
                                />
                                {previewUrl && (
                                    <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                        <Image
                                            src={previewUrl}
                                            alt={t('input.labels.coverImage')}
                                            radius="md"
                                            h={180}
                                            w="100%"
                                            fit="cover"
                                        />
                                        <Group justify="space-between" align="center" mt="xs" px={4}>
                                            <Text size="xs" c="dimmed" truncate className="max-w-[85%]">
                                                {form.data.cover_image instanceof File
                                                    ? form.data.cover_image.name
                                                    : form.data.cover_image}
                                            </Text>
                                            <Tooltip label={t('actions.delete')} position="top" withArrow>
                                                <ActionIcon
                                                    variant="light"
                                                    color="red"
                                                    size="sm"
                                                    radius="xl"
                                                    aria-label={`${t('actions.delete')} ${t('input.labels.coverImage')}`}
                                                    onClick={() => {
                                                        const wasString =
                                                            typeof form.data.cover_image === 'string';
                                                        form.setData('cover_image', null);
                                                        if (wasString) {
                                                            form.setData('remove_cover_image', true);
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
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <SwitchField
                                label={t('input.labels.active')}
                                description={t('input.helptexts.active')}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) => {
                                    form.setData('is_active', event.currentTarget.checked);
                                    if (form.errors.is_active) {
                                        form.clearErrors('is_active');
                                    }
                                }}
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t('actions.delete') }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
