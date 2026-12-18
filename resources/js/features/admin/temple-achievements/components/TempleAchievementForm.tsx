import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';

interface TempleAchievementFormProps {
    item?: TempleAchievementItem;

    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleAchievementForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleAchievementFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        achievement_name: item?.achievement_name != null ? String(item.achievement_name) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        achievement_image: item?.achievement_image != null ? String(item.achievement_image) : '',
        achievement_icon: item?.achievement_icon != null ? String(item.achievement_icon) : '',
        achievement_icon_color: item?.achievement_icon_color != null ? String(item.achievement_icon_color) : '',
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
            <AppStack gap="md">
                <SectionCard title="Thông tin chi tiết">
                    <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Tên thành tựu"
                            value={String(data.achievement_name ?? '')}
                            error={errors.achievement_name}
                            onChange={(event) => setData('achievement_name', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Mã định danh (Slug)"
                            value={String(data.slug ?? '')}
                            error={errors.slug}
                            onChange={(event) => setData('slug', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Đường dẫn ảnh"
                            value={String(data.achievement_image ?? '')}
                            error={errors.achievement_image}
                            onChange={(event) => setData('achievement_image', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Icon"
                            value={String(data.achievement_icon ?? '')}
                            error={errors.achievement_icon}
                            onChange={(event) => setData('achievement_icon', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Màu icon"
                            value={String(data.achievement_icon_color ?? '')}
                            error={errors.achievement_icon_color}
                            onChange={(event) => setData('achievement_icon_color', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label="Thứ tự hiển thị"
                            value={Number(data.display_order ?? 0)}
                            error={errors.display_order}
                            onChange={(value) => setData('display_order', Number(value || 0))}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Kích hoạt"
                            checked={Boolean(data.is_active)}
                            error={errors.is_active}
                            onChange={(event) => setData('is_active', event.currentTarget.checked)}
                        />
                    </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <AppGroup justify="space-between">
                    <AppGroup>
                        <AppButton type="submit" loading={processing}>
                            {item ? 'Cập nhật' : 'Tạo mới'}
                        </AppButton>
                        <AppButton variant="default" onClick={() => router.visit(cancelUrl)}>
                            Quay lại
                        </AppButton>
                    </AppGroup>

                    {deleteConfirmationUrl && (
                        <AppButton color="red" variant="light" onClick={() => router.visit(deleteConfirmationUrl)}>
                            Xóa bản ghi
                        </AppButton>
                    )}
                </AppGroup>
            </AppStack>
        </form>
    );
}
