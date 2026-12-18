import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleRefugeRegistrationCreateProps } from '@/features/admin/temple-refuge-registrations/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleRefugeRegistrationForm = lazy(
    () => import('@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm'),
);

export default function TempleRefugeRegistrationCreate({ buddhistOptions, genderOptions, statusOptions, urls }: TempleRefugeRegistrationCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Đăng ký Quy Y Tam Bảo">
            <AppStack>
                <PageHeader
                    title="Thêm mới Đăng ký Quy Y Tam Bảo"
                    description="Quản lý hồ sơ đăng ký quy y và cấp pháp danh."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đăng ký Quy Y Tam Bảo', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugeRegistrationForm
                    buddhistOptions={buddhistOptions}
                    genderOptions={genderOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
