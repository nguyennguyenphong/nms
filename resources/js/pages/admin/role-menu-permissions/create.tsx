import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { RoleMenuPermissionCreateProps } from '@/features/admin/role-menu-permissions/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleMenuPermissionForm = lazy(
    () => import('@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm'),
);

export default function RoleMenuPermissionCreate({ roleOptions, menuOptions, urls }: RoleMenuPermissionCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Phân quyền Menu theo Vai trò">
            <AppStack>
                <PageHeader
                    title="Thêm mới Phân quyền Menu theo Vai trò"
                    description="Cấu hình hiển thị từng mục menu theo vai trò người dùng."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân quyền Menu theo Vai trò', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <RoleMenuPermissionForm
                    roleOptions={roleOptions}
                    menuOptions={menuOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
