import { Stack } from '@mantine/core';

import RoleMenuPermissionForm from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm';
import type { RoleMenuPermissionCreateProps } from '@/features/admin/role-menu-permissions/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function RoleMenuPermissionCreate({ roleOptions, menuOptions, urls }: RoleMenuPermissionCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Phân quyền Menu theo Vai trò">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Phân quyền Menu theo Vai trò"
                    description="Cấu hình hiển thị từng mục menu theo vai trò người dùng."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân quyền Menu theo Vai trò', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <RoleMenuPermissionForm
                    roleOptions={roleOptions}
                    menuOptions={menuOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
