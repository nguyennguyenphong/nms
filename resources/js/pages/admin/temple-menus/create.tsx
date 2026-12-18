import { Stack } from '@mantine/core';

import TempleMenuForm from '@/features/admin/temple-menus/components/TempleMenuForm';
import type { TempleMenuCreateProps } from '@/features/admin/temple-menus/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleMenuCreate({ guardOptions, visibilityOptions, typeOptions, targetOptions, parentOptions, urls }: TempleMenuCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Menu hệ thống">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Menu hệ thống"
                    description="Quản lý cấu trúc menu quản trị và menu website."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Menu hệ thống', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleMenuForm
                    guardOptions={guardOptions}
                    visibilityOptions={visibilityOptions}
                    typeOptions={typeOptions}
                    targetOptions={targetOptions}
                    parentOptions={parentOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
