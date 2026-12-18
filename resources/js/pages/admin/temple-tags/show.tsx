import { Stack } from '@mantine/core';

import TempleTagForm from '@/features/admin/temple-tags/components/TempleTagForm';
import type { TempleTagShowProps } from '@/features/admin/temple-tags/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleTagShow({ item, urls }: TempleTagShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thẻ nội dung (Tags)`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.name ?? 'Thẻ nội dung (Tags)')}
                    description="Quản lý các thẻ phân loại bài viết và sự kiện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thẻ nội dung (Tags)', href: urls.index },
                        { label: String(item.name ?? '#' + item.id) },
                    ]}
                />

                <TempleTagForm
                    item={item}
                    
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
