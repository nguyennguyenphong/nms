import { router, useForm } from '@inertiajs/react';
import { ActionIcon, Grid, Group, Paper, Stack, Text } from '@mantine/core';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { SelectOption, TempleHeroItem, TempleHeroSlideItem } from '../types';

interface TempleHeroFormProps {
    item?: TempleHeroItem;
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    sourceTypeOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleHeroForm({
    item,
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleHeroFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<{
        title: string;
        slug: string;
        menu_id: string;
        hero_mode: string;
        display_type: number;
        description: string;
        background_image: string;
        background_color: string;
        text_color: string;
        cta_text: string;
        cta_link: string;
        overlay_opacity: number;
        marquee_speed: number;
        autoplay_interval: number;
        display_order: number;
        source_type: string;
        source_limit: number;
        items: TempleHeroSlideItem[];
        is_active: boolean;
    }>({
        title: item?.title != null ? String(item.title) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        menu_id: item?.menu_id != null ? String(item.menu_id) : '',
        hero_mode: item?.hero_mode ?? 'image_text',
        display_type: item?.display_type != null ? Number(item.display_type) : 1,
        description: item?.description ?? '',
        background_image: item?.background_image ?? '',
        background_color: item?.background_color ?? '#7c2d12',
        text_color: item?.text_color ?? '#ffffff',
        cta_text: item?.cta_text ?? '',
        cta_link: item?.cta_link ?? '',
        overlay_opacity: item?.overlay_opacity ?? 40,
        marquee_speed: item?.marquee_speed ?? 30,
        autoplay_interval: item?.autoplay_interval ?? 5000,
        display_order: item?.display_order ?? 0,
        source_type: item?.source_type != null ? String(item.source_type) : 'manual',
        source_limit: item?.source_limit != null ? Number(item.source_limit) : 5,
        items: Array.isArray(item?.items) ? item.items : [],
        is_active: item ? Boolean(item.is_active) : true,
    });

    const isMarquee = data.hero_mode.startsWith('marquee_');
    const isCarousel = data.hero_mode === 'carousel';

    const handleAddSlide = () => {
        setData('items', [...data.items, { title: '', subtitle: '', image: '', link: '' }]);
    };

    const handleUpdateSlide = (index: number, key: keyof TempleHeroSlideItem, value: string) => {
        const next = data.items.map((slide, idx) => (idx === index ? { ...slide, [key]: value } : slide));
        setData('items', next);
    };

    const handleRemoveSlide = (index: number) => {
        setData('items', data.items.filter((_, idx) => idx !== index));
    };

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (method === 'put') {
            put(actionUrl);
            return;
        }
        post(actionUrl);
    };

    return (
        <form onSubmit={handleSubmit}>
            <Stack gap="md">
                <SectionCard title="Cấu hình chung">
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                label="Tiêu đề Hero"
                                value={data.title}
                                error={errors.title}
                                onChange={(e) => setData('title', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                label="Mã định danh (Slug)"
                                value={data.slug}
                                error={errors.slug}
                                onChange={(e) => setData('slug', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <SelectField
                                required
                                label="Chế độ hiển thị (Hero Mode)"
                                placeholder="Chọn chế độ hiển thị"
                                data={heroModeOptions}
                                value={data.hero_mode}
                                error={errors.hero_mode}
                                onChange={(value) => setData('hero_mode', value ?? 'image_text')}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <SelectField
                                searchable
                                clearable
                                label="Menu / Trang áp dụng (để trống = toàn trang)"
                                placeholder="Chọn menu"
                                data={menuOptions}
                                value={data.menu_id || null}
                                error={errors.menu_id}
                                onChange={(value) => setData('menu_id', value ?? '')}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextareaField
                                autosize
                                minRows={2}
                                label="Mô tả / Phụ đề"
                                value={data.description}
                                error={errors.description}
                                onChange={(e) => setData('description', e.currentTarget.value)}
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>

                <SectionCard title="Giao diện & Hiệu ứng">
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                label="Ảnh nền mặc định (URL)"
                                value={data.background_image}
                                error={errors.background_image}
                                onChange={(e) => setData('background_image', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 3 }}>
                            <TextField
                                label="Màu nền (Hex/CSS)"
                                value={data.background_color}
                                error={errors.background_color}
                                onChange={(e) => setData('background_color', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 3 }}>
                            <TextField
                                label="Màu chữ (Hex/CSS)"
                                value={data.text_color}
                                error={errors.text_color}
                                onChange={(e) => setData('text_color', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <TextField
                                label="Nút hành động (CTA Text)"
                                value={data.cta_text}
                                error={errors.cta_text}
                                onChange={(e) => setData('cta_text', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <TextField
                                label="Liên kết nút (CTA Link)"
                                value={data.cta_link}
                                error={errors.cta_link}
                                onChange={(e) => setData('cta_link', e.currentTarget.value)}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label="Độ mờ lớp phủ nền (%)"
                                min={0}
                                max={95}
                                value={data.overlay_opacity}
                                error={errors.overlay_opacity}
                                onChange={(v) => setData('overlay_opacity', Number(v || 0))}
                            />
                        </Grid.Col>
                        {isMarquee && (
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <NumberField
                                    label="Tốc độ Marquee (giây/vòng)"
                                    min={5}
                                    max={120}
                                    value={data.marquee_speed}
                                    error={errors.marquee_speed}
                                    onChange={(v) => setData('marquee_speed', Number(v || 30))}
                                />
                            </Grid.Col>
                        )}
                        {isCarousel && (
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <NumberField
                                    label="Chuyển slide tự động (ms)"
                                    min={1500}
                                    max={20000}
                                    step={500}
                                    value={data.autoplay_interval}
                                    error={errors.autoplay_interval}
                                    onChange={(v) => setData('autoplay_interval', Number(v || 5000))}
                                />
                            </Grid.Col>
                        )}
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <SelectField
                                required
                                label="Nguồn dữ liệu tự động"
                                data={sourceTypeOptions}
                                value={data.source_type}
                                error={errors.source_type}
                                onChange={(v) => setData('source_type', v ?? 'manual')}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label="Giới hạn mục tự động"
                                min={1}
                                max={20}
                                value={data.source_limit}
                                error={errors.source_limit}
                                onChange={(v) => setData('source_limit', Number(v || 5))}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label="Thứ tự ưu tiên"
                                min={0}
                                max={9999}
                                value={data.display_order}
                                error={errors.display_order}
                                onChange={(v) => setData('display_order', Number(v || 0))}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <SwitchField
                                label="Kích hoạt hiển thị trên website"
                                checked={data.is_active}
                                error={errors.is_active}
                                onChange={(e) => setData('is_active', e.currentTarget.checked)}
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>

                {(isMarquee || isCarousel) && (
                    <SectionCard title="Danh sách Slide / Mục Marquee (tùy chọn)">
                        <Stack gap="sm">
                            {data.items.map((slide, index) => (
                                <Paper key={index} withBorder p="sm" radius="md">
                                    <Group justify="space-between" mb="xs">
                                        <Text size="sm" fw={600}>
                                            Mục #{index + 1}
                                        </Text>
                                        <ActionIcon
                                            color="red"
                                            variant="subtle"
                                            onClick={() => handleRemoveSlide(index)}
                                            aria-label="Xóa mục"
                                        >
                                            <Icon name="trash" size={16} />
                                        </ActionIcon>
                                    </Group>
                                    <Grid>
                                        <Grid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                label="Tiêu đề"
                                                value={slide.title}
                                                onChange={(e) => handleUpdateSlide(index, 'title', e.currentTarget.value)}
                                            />
                                        </Grid.Col>
                                        <Grid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                label="Mô tả ngắn"
                                                value={slide.subtitle}
                                                onChange={(e) => handleUpdateSlide(index, 'subtitle', e.currentTarget.value)}
                                            />
                                        </Grid.Col>
                                        <Grid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                label="Đường dẫn ảnh"
                                                value={slide.image}
                                                onChange={(e) => handleUpdateSlide(index, 'image', e.currentTarget.value)}
                                            />
                                        </Grid.Col>
                                        <Grid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                label="Liên kết khi nhấp"
                                                value={slide.link}
                                                onChange={(e) => handleUpdateSlide(index, 'link', e.currentTarget.value)}
                                            />
                                        </Grid.Col>
                                    </Grid>
                                </Paper>
                            ))}

                            <Group>
                                <AppButton
                                    type="button"
                                    variant="light"
                                    leftSection={<Icon name="plus" size={16} />}
                                    onClick={handleAddSlide}
                                >
                                    Thêm Slide / Mục Marquee
                                </AppButton>
                            </Group>
                        </Stack>
                    </SectionCard>
                )}

                <Group justify="space-between">
                    <Group>
                        <AppButton type="submit" loading={processing}>
                            {item ? 'Cập nhật' : 'Tạo mới'}
                        </AppButton>
                        <AppButton variant="default" onClick={() => router.visit(cancelUrl)}>
                            Quay lại
                        </AppButton>
                    </Group>

                    {deleteConfirmationUrl && (
                        <AppButton color="red" variant="light" onClick={() => router.visit(deleteConfirmationUrl)}>
                            Xóa bản ghi
                        </AppButton>
                    )}
                </Group>
            </Stack>
        </form>
    );
}
