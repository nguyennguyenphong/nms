import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { VolunteerTeamItem, SelectOption } from '@/features/admin/volunteer-teams/types';

interface VolunteerTeamFormProps {
    item?: VolunteerTeamItem;
    leaderOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function VolunteerTeamForm({
    item,
    leaderOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerTeamFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        team_name: item?.team_name != null ? String(item.team_name) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        leader_id: item?.leader_id != null ? String(item.leader_id) : '',
        description: item?.description != null ? String(item.description) : '',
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
                            label="Tên đội"
                            value={String(data.team_name ?? '')}
                            error={errors.team_name}
                            onChange={(event) => setData('team_name', event.currentTarget.value)}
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
                        <SelectField
                            searchable
                            clearable
                            label="Đội trưởng"
                            placeholder="Chọn đội trưởng"
                            data={leaderOptions}
                            value={data.leader_id ? String(data.leader_id) : null}
                            error={errors.leader_id}
                            onChange={(value) => setData('leader_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Mô tả nhiệm vụ"
                            value={String(data.description ?? '')}
                            error={errors.description}
                            onChange={(event) => setData('description', event.currentTarget.value)}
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
