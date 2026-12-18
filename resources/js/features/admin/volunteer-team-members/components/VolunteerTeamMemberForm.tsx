import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { VolunteerTeamMemberItem, SelectOption } from '@/features/admin/volunteer-team-members/types';

interface VolunteerTeamMemberFormProps {
    item?: VolunteerTeamMemberItem;
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function VolunteerTeamMemberForm({
    item,
    teamOptions,
    buddhistOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerTeamMemberFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        team_id: item?.team_id != null ? String(item.team_id) : '',
        buddhist_id: item?.buddhist_id != null ? String(item.buddhist_id) : '',
        joined_at: item?.joined_at != null ? String(item.joined_at) : '',
        left_at: item?.left_at != null ? String(item.left_at) : '',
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
                        <SelectField required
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
                        <SelectField required
                            searchable
                            clearable
                            label="Phật tử / Thành viên"
                            placeholder="Chọn phật tử / thành viên"
                            data={buddhistOptions}
                            value={data.buddhist_id ? String(data.buddhist_id) : null}
                            error={errors.buddhist_id}
                            onChange={(value) => setData('buddhist_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Ngày tham gia (YYYY-MM-DD)"
                            value={String(data.joined_at ?? '')}
                            error={errors.joined_at}
                            onChange={(event) => setData('joined_at', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Ngày rời đội (YYYY-MM-DD)"
                            value={String(data.left_at ?? '')}
                            error={errors.left_at}
                            onChange={(event) => setData('left_at', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Đang tham gia"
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
