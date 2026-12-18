import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleWebAnnouncementItem, SelectOption } from '@/features/admin/temple-web-announcements/types';

interface TempleWebAnnouncementFormProps {
    item?: TempleWebAnnouncementItem;
    priorityOptions: SelectOption[];
    statusOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleWebAnnouncementForm({
    item,
    priorityOptions,
    statusOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleWebAnnouncementFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        title: item?.title != null ? String(item.title) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        priority: item?.priority != null ? String(item.priority) : '',
        status: item?.status != null ? String(item.status) : '',
        publish_start: item?.publish_start != null ? String(item.publish_start) : '',
        publish_end: item?.publish_end != null ? String(item.publish_end) : '',
        summary: item?.summary != null ? String(item.summary) : '',
        content: item?.content != null ? String(item.content) : '',
        is_pinned: item ? Boolean(item.is_pinned) : false,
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
                            label="Tiêu đề"
                            value={String(data.title ?? '')}
                            error={errors.title}
                            onChange={(event) => setData('title', event.currentTarget.value)}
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
                            label="Mức ưu tiên"
                            placeholder="Chọn mức ưu tiên"
                            data={priorityOptions}
                            value={data.priority ? String(data.priority) : null}
                            error={errors.priority}
                            onChange={(value) => setData('priority', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Trạng thái"
                            placeholder="Chọn trạng thái"
                            data={statusOptions}
                            value={data.status ? String(data.status) : null}
                            error={errors.status}
                            onChange={(value) => setData('status', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Bắt đầu hiển thị"
                            value={String(data.publish_start ?? '')}
                            error={errors.publish_start}
                            onChange={(event) => setData('publish_start', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Kết thúc hiển thị"
                            value={String(data.publish_end ?? '')}
                            error={errors.publish_end}
                            onChange={(event) => setData('publish_end', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Tóm tắt"
                            value={String(data.summary ?? '')}
                            error={errors.summary}
                            onChange={(event) => setData('summary', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField required
                            autosize
                            minRows={3}
                            label="Nội dung chi tiết"
                            value={String(data.content ?? '')}
                            error={errors.content}
                            onChange={(event) => setData('content', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Ghim thông báo"
                            checked={Boolean(data.is_pinned)}
                            error={errors.is_pinned}
                            onChange={(event) => setData('is_pinned', event.currentTarget.checked)}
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
