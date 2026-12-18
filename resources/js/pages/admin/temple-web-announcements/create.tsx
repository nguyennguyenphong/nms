import { Stack } from '@mantine/core';

import TempleWebAnnouncementForm from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm';
import type { TempleWebAnnouncementCreateProps } from '@/features/admin/temple-web-announcements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleWebAnnouncementCreate({ priorityOptions, statusOptions, urls }: TempleWebAnnouncementCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thông báo Website">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Thông báo Website"
                    description="Quản lý thông báo hiển thị trên cổng thông tin chùa."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thông báo Website', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleWebAnnouncementForm
                    priorityOptions={priorityOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
