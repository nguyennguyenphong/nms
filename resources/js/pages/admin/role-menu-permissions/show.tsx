import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { RoleMenuPermissionShowProps } from '@/features/admin/role-menu-permissions/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleMenuPermissionForm = lazy(
    () => import('@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm'),
);

export default function RoleMenuPermissionShow({ item, roleOptions, menuOptions, urls }: RoleMenuPermissionShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Phân quyền Menu theo Vai trò`}>
            <AppStack>
                <PageHeader
                    title={String(item.menu_title ?? 'Phân quyền Menu theo Vai trò')}
                    description="Cấu hình hiển thị từng mục menu theo vai trò người dùng."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân quyền Menu theo Vai trò', href: urls.index },
                        { label: String(item.menu_title ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <RoleMenuPermissionForm
                    item={item}
                    roleOptions={roleOptions}
                    menuOptions={menuOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
