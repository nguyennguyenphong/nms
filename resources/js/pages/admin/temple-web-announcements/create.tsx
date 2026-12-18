import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleWebAnnouncementCreateProps } from '@/features/admin/temple-web-announcements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleWebAnnouncementForm = lazy(
    () => import('@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm'),
);

export default function TempleWebAnnouncementCreate({ priorityOptions, statusOptions, urls }: TempleWebAnnouncementCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thông báo Website">
            <AppStack>
                <PageHeader
                    title="Thêm mới Thông báo Website"
                    description="Quản lý thông báo hiển thị trên cổng thông tin chùa."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thông báo Website', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <TempleWebAnnouncementForm
                    priorityOptions={priorityOptions}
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
