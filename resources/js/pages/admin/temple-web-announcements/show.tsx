import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleWebAnnouncementShowProps } from '@/features/admin/temple-web-announcements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleWebAnnouncementForm = lazy(
    () => import('@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm'),
);

export default function TempleWebAnnouncementShow({ item, priorityOptions, statusOptions, urls }: TempleWebAnnouncementShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thông báo Website`}>
            <AppStack>
                <PageHeader
                    title={String(item.title ?? 'Thông báo Website')}
                    description="Quản lý thông báo hiển thị trên cổng thông tin chùa."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thông báo Website', href: urls.index },
                        { label: String(item.title ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleWebAnnouncementForm
                    item={item}
                    priorityOptions={priorityOptions}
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
