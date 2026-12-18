import { Stack } from '@mantine/core';

import TempleRefugeRegistrationForm from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm';
import type { TempleRefugeRegistrationCreateProps } from '@/features/admin/temple-refuge-registrations/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleRefugeRegistrationCreate({ buddhistOptions, genderOptions, statusOptions, urls }: TempleRefugeRegistrationCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Đăng ký Quy Y Tam Bảo">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Đăng ký Quy Y Tam Bảo"
                    description="Quản lý hồ sơ đăng ký quy y và cấp pháp danh."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đăng ký Quy Y Tam Bảo', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleRefugeRegistrationForm
                    buddhistOptions={buddhistOptions}
                    genderOptions={genderOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
