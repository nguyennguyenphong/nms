import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { FaqItem, SelectOption } from '@/features/admin/faqs/types';

interface FaqFormProps {
    item?: FaqItem;
    categoryOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function FaqForm({
    item,
    categoryOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: FaqFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        category: item?.category != null ? String(item.category) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        question: item?.question != null ? String(item.question) : '',
        answer: item?.answer != null ? String(item.answer) : '',
        display_order: item?.display_order != null ? Number(item.display_order) : 0,
        is_active: item ? Boolean(item.is_active) : true,
    });

    const handleSubmit = (event: SyntheticEvent) => {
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
                        <SelectField required
                            searchable
                            clearable
                            label="Danh mục"
                            placeholder="Chọn danh mục"
                            data={categoryOptions}
                            value={data.category ? String(data.category) : null}
                            error={errors.category}
                            onChange={(value) => setData('category', value ?? '')}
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
                        <TextField required
                            label="Câu hỏi"
                            value={String(data.question ?? '')}
                            error={errors.question}
                            onChange={(event) => setData('question', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField required
                            autosize
                            minRows={3}
                            label="Câu trả lời"
                            value={String(data.answer ?? '')}
                            error={errors.answer}
                            onChange={(event) => setData('answer', event.currentTarget.value)}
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
