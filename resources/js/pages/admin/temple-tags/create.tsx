import { Stack } from '@mantine/core';

import TempleTagForm from '@/features/admin/temple-tags/components/TempleTagForm';
import type { TempleTagCreateProps } from '@/features/admin/temple-tags/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleTagCreate({ urls }: TempleTagCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thẻ nội dung (Tags)">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Thẻ nội dung (Tags)"
                    description="Quản lý các thẻ phân loại bài viết và sự kiện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thẻ nội dung (Tags)', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleTagForm
                    
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
