import { router, useForm } from '@inertiajs/react';
import { Grid, Group, Stack } from '@mantine/core';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleMenuItem, SelectOption } from '../types';

interface TempleMenuFormProps {
    item?: TempleMenuItem;
    guardOptions: SelectOption[];
    visibilityOptions: SelectOption[];
    typeOptions: SelectOption[];
    targetOptions: SelectOption[];
    parentOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleMenuForm({
    item,
    guardOptions,
    visibilityOptions,
    typeOptions,
    targetOptions,
    parentOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleMenuFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        title: item?.title != null ? String(item.title) : '',
        title_vi: item?.title_vi != null ? String(item.title_vi) : '',
        title_en: item?.title_en != null ? String(item.title_en) : '',
        title_zh: item?.title_zh != null ? String(item.title_zh) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        link: item?.link != null ? String(item.link) : '',
        icon: item?.icon != null ? String(item.icon) : '',
        guard_name: item?.guard_name != null ? String(item.guard_name) : '',
        visibility: item?.visibility != null ? String(item.visibility) : '',
        type: item?.type != null ? String(item.type) : '',
        target: item?.target != null ? String(item.target) : '',
        parent_id: item?.parent_id != null ? String(item.parent_id) : '',
        display_order: item?.display_order != null ? Number(item.display_order) : 0,
        is_active: item ? Boolean(item.is_active) : true,
    });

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
                <SectionCard title="Thông tin chi tiết">
                    <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Tiêu đề"
                            value={String(data.title ?? '')}
                            error={errors.title}
                            onChange={(event) => setData('title', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Tiêu đề (Tiếng Việt)"
                            value={String(data.title_vi ?? '')}
                            error={errors.title_vi}
                            onChange={(event) => setData('title_vi', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Tiêu đề (English)"
                            value={String(data.title_en ?? '')}
                            error={errors.title_en}
                            onChange={(event) => setData('title_en', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Tiêu đề (中文)"
                            value={String(data.title_zh ?? '')}
                            error={errors.title_zh}
                            onChange={(event) => setData('title_zh', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Mã định danh (Slug)"
                            value={String(data.slug ?? '')}
                            error={errors.slug}
                            onChange={(event) => setData('slug', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Đường dẫn / Route"
                            value={String(data.link ?? '')}
                            error={errors.link}
                            onChange={(event) => setData('link', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Icon"
                            value={String(data.icon ?? '')}
                            error={errors.icon}
                            onChange={(event) => setData('icon', event.currentTarget.value)}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Guard"
                            placeholder="Chọn guard"
                            data={guardOptions}
                            value={data.guard_name ? String(data.guard_name) : null}
                            error={errors.guard_name}
                            onChange={(value) => setData('guard_name', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Hiển thị"
                            placeholder="Chọn hiển thị"
                            data={visibilityOptions}
                            value={data.visibility ? String(data.visibility) : null}
                            error={errors.visibility}
                            onChange={(value) => setData('visibility', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Loại menu"
                            placeholder="Chọn loại menu"
                            data={typeOptions}
                            value={data.type ? String(data.type) : null}
                            error={errors.type}
                            onChange={(value) => setData('type', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Target"
                            placeholder="Chọn target"
                            data={targetOptions}
                            value={data.target ? String(data.target) : null}
                            error={errors.target}
                            onChange={(value) => setData('target', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Menu cha"
                            placeholder="Chọn menu cha"
                            data={parentOptions}
                            value={data.parent_id ? String(data.parent_id) : null}
                            error={errors.parent_id}
                            onChange={(value) => setData('parent_id', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label="Thứ tự hiển thị"
                            value={Number(data.display_order ?? 0)}
                            error={errors.display_order}
                            onChange={(value) => setData('display_order', Number(value || 0))}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Kích hoạt"
                            checked={Boolean(data.is_active)}
                            error={errors.is_active}
                            onChange={(event) => setData('is_active', event.currentTarget.checked)}
                        />
                    </Grid.Col>
                    </Grid>
                </SectionCard>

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
