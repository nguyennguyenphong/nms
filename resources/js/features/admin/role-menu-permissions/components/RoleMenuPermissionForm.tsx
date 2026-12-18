import { router, useForm } from '@inertiajs/react';
import { Grid, Group, Stack } from '@mantine/core';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { RoleMenuPermissionItem, SelectOption } from '../types';

interface RoleMenuPermissionFormProps {
    item?: RoleMenuPermissionItem;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function RoleMenuPermissionForm({
    item,
    roleOptions,
    menuOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: RoleMenuPermissionFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        role_id: item?.role_id != null ? String(item.role_id) : '',
        menu_id: item?.menu_id != null ? String(item.menu_id) : '',
        can_view: item ? Boolean(item.can_view) : true,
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
                        <SelectField required
                            searchable
                            clearable
                            label="Vai trò"
                            placeholder="Chọn vai trò"
                            data={roleOptions}
                            value={data.role_id ? String(data.role_id) : null}
                            error={errors.role_id}
                            onChange={(value) => setData('role_id', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Menu hệ thống"
                            placeholder="Chọn menu hệ thống"
                            data={menuOptions}
                            value={data.menu_id ? String(data.menu_id) : null}
                            error={errors.menu_id}
                            onChange={(value) => setData('menu_id', value ?? '')}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label="Cho phép xem"
                            checked={Boolean(data.can_view)}
                            error={errors.can_view}
                            onChange={(event) => setData('can_view', event.currentTarget.checked)}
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
