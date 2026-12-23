import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { VolunteerAssignmentItem, SelectOption } from '@/features/admin/volunteer-assignments/types';

interface VolunteerAssignmentFormProps {
    item?: VolunteerAssignmentItem;
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    statusOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function VolunteerAssignmentForm({
    item,
    teamOptions,
    eventOptions,
    buddhistOptions,
    statusOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerAssignmentFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        slug: item?.slug != null ? String(item.slug) : '',
        team_id: item?.team_id != null ? String(item.team_id) : '',
        event_id: item?.event_id != null ? String(item.event_id) : '',
        buddhist_id: item?.buddhist_id != null ? String(item.buddhist_id) : '',
        status: item?.status != null ? String(item.status) : '',
        shift_start: item?.shift_start != null ? String(item.shift_start) : '',
        shift_end: item?.shift_end != null ? String(item.shift_end) : '',
        task_description: item?.task_description != null ? String(item.task_description) : '',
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
                            label="Mã phân công (Slug)"
                            value={String(data.slug ?? '')}
                            error={errors.slug}
                            onChange={(event) => setData('slug', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Đội tình nguyện"
                            placeholder="Chọn đội tình nguyện"
                            data={teamOptions}
                            value={data.team_id ? String(data.team_id) : null}
                            error={errors.team_id}
                            onChange={(value) => setData('team_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Sự kiện"
                            placeholder="Chọn sự kiện"
                            data={eventOptions}
                            value={data.event_id ? String(data.event_id) : null}
                            error={errors.event_id}
                            onChange={(value) => setData('event_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Phật tử"
                            placeholder="Chọn phật tử"
                            data={buddhistOptions}
                            value={data.buddhist_id ? String(data.buddhist_id) : null}
                            error={errors.buddhist_id}
                            onChange={(value) => setData('buddhist_id', value ?? '')}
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
                            label="Bắt đầu ca (YYYY-MM-DD HH:mm)"
                            value={String(data.shift_start ?? '')}
                            error={errors.shift_start}
                            onChange={(event) => setData('shift_start', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Kết thúc ca (YYYY-MM-DD HH:mm)"
                            value={String(data.shift_end ?? '')}
                            error={errors.shift_end}
                            onChange={(event) => setData('shift_end', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField required
                            autosize
                            minRows={3}
                            label="Mô tả công việc"
                            value={String(data.task_description ?? '')}
                            error={errors.task_description}
                            onChange={(event) => setData('task_description', event.currentTarget.value)}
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
