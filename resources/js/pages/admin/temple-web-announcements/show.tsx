import { Stack } from '@mantine/core';

import TempleWebAnnouncementForm from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm';
import type { TempleWebAnnouncementShowProps } from '@/features/admin/temple-web-announcements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleWebAnnouncementShow({ item, priorityOptions, statusOptions, urls }: TempleWebAnnouncementShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thông báo Website`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.title ?? 'Thông báo Website')}
                    description="Quản lý thông báo hiển thị trên cổng thông tin chùa."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thông báo Website', href: urls.index },
                        { label: String(item.title ?? '#' + item.id) },
                    ]}
                />

                <TempleWebAnnouncementForm
                    item={item}
                    priorityOptions={priorityOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
