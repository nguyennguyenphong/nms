import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { ExportTemplateItem, SelectOption } from '@/features/admin/export-templates/types';

interface ExportTemplateFormProps {
    item?: ExportTemplateItem;
    typeOptions: SelectOption[];
    orientationOptions: SelectOption[];
    paperSizeOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function ExportTemplateForm({
    item,
    typeOptions,
    orientationOptions,
    paperSizeOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: ExportTemplateFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        name: item?.name != null ? String(item.name) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        type: item?.type != null ? String(item.type) : '',
        orientation: item?.orientation != null ? String(item.orientation) : '',
        paper_size: item?.paper_size != null ? String(item.paper_size) : '',
        description: item?.description != null ? String(item.description) : '',
        html_content: item?.html_content != null ? String(item.html_content) : '',
        css_content: item?.css_content != null ? String(item.css_content) : '',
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
                            label="Tên mẫu"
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
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Loại mẫu"
                            placeholder="Chọn loại mẫu"
                            data={typeOptions}
                            value={data.type ? String(data.type) : null}
                            error={errors.type}
                            onChange={(value) => setData('type', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Hướng giấy"
                            placeholder="Chọn hướng giấy"
                            data={orientationOptions}
                            value={data.orientation ? String(data.orientation) : null}
                            error={errors.orientation}
                            onChange={(value) => setData('orientation', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Khổ giấy"
                            placeholder="Chọn khổ giấy"
                            data={paperSizeOptions}
                            value={data.paper_size ? String(data.paper_size) : null}
                            error={errors.paper_size}
                            onChange={(value) => setData('paper_size', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Mô tả"
                            value={String(data.description ?? '')}
                            error={errors.description}
                            onChange={(event) => setData('description', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Nội dung HTML"
                            value={String(data.html_content ?? '')}
                            error={errors.html_content}
                            onChange={(event) => setData('html_content', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Nội dung CSS"
                            value={String(data.css_content ?? '')}
                            error={errors.css_content}
                            onChange={(event) => setData('css_content', event.currentTarget.value)}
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
