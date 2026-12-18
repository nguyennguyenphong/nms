import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleTagItem } from '@/features/admin/temple-tags/types';

interface TempleTagFormProps {
    item?: TempleTagItem;

    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleTagForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleTagFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        name: item?.name != null ? String(item.name) : '',
        slug: item?.slug != null ? String(item.slug) : '',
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
                            label="Tên thẻ"
                            value={String(data.name ?? '')}
                            error={errors.name}
                            onChange={(event) => setData('name', event.currentTarget.value)}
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
