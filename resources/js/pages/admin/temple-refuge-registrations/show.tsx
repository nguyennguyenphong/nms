import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleRefugeRegistrationShowProps } from '@/features/admin/temple-refuge-registrations/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleRefugeRegistrationForm = lazy(
    () => import('@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm'),
);

export default function TempleRefugeRegistrationShow({ item, buddhistOptions, genderOptions, statusOptions, urls }: TempleRefugeRegistrationShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Đăng ký Quy Y Tam Bảo`}>
            <AppStack>
                <PageHeader
                    title={String(item.full_name ?? 'Đăng ký Quy Y Tam Bảo')}
                    description="Quản lý hồ sơ đăng ký quy y và cấp pháp danh."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đăng ký Quy Y Tam Bảo', href: urls.index },
                        { label: String(item.full_name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugeRegistrationForm
                    item={item}
                    buddhistOptions={buddhistOptions}
                    genderOptions={genderOptions}
                    statusOptions={statusOptions}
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
