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

import type { CommentItem, SelectOption } from '@/features/admin/comments/types';

interface CommentFormProps {
    item?: CommentItem;
    userOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function CommentForm({
    item,
    userOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: CommentFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        commentable_type: item?.commentable_type != null ? String(item.commentable_type) : '',
        commentable_id: item?.commentable_id != null ? Number(item.commentable_id) : 0,
        user_id: item?.user_id != null ? String(item.user_id) : '',
        content: item?.content != null ? String(item.content) : '',
        spam_reason: item?.spam_reason != null ? String(item.spam_reason) : '',
        is_approved: item ? Boolean(item.is_approved) : false,
        is_pinned: item ? Boolean(item.is_pinned) : false,
        is_spam: item ? Boolean(item.is_spam) : false,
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
                        <TextField required
                            label="Loại đối tượng"
                            value={String(data.commentable_type ?? '')}
                            error={errors.commentable_type}
                            onChange={(event) => setData('commentable_type', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <NumberField required
                            label="ID đối tượng"
                            value={Number(data.commentable_id ?? 0)}
                            error={errors.commentable_id}
                            onChange={(value) => setData('commentable_id', Number(value || 0))}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Người bình luận"
                            placeholder="Chọn người bình luận"
                            data={userOptions}
                            value={data.user_id ? String(data.user_id) : null}
                            error={errors.user_id}
                            onChange={(value) => setData('user_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField required
                            autosize
                            minRows={3}
                            label="Nội dung"
                            value={String(data.content ?? '')}
                            error={errors.content}
                            onChange={(event) => setData('content', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Lý do spam"
                            value={String(data.spam_reason ?? '')}
                            error={errors.spam_reason}
                            onChange={(event) => setData('spam_reason', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Duyệt hiển thị"
                            checked={Boolean(data.is_approved)}
                            error={errors.is_approved}
                            onChange={(event) => setData('is_approved', event.currentTarget.checked)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Ghim bình luận"
                            checked={Boolean(data.is_pinned)}
                            error={errors.is_pinned}
                            onChange={(event) => setData('is_pinned', event.currentTarget.checked)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Đánh dấu spam"
                            checked={Boolean(data.is_spam)}
                            error={errors.is_spam}
                            onChange={(event) => setData('is_spam', event.currentTarget.checked)}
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
