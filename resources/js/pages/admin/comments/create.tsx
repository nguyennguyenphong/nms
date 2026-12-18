import { Stack } from '@mantine/core';

import CommentForm from '@/features/admin/comments/components/CommentForm';
import type { CommentCreateProps } from '@/features/admin/comments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function CommentCreate({ userOptions, urls }: CommentCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Quản lý bình luận">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Quản lý bình luận"
                    description="Kiểm duyệt, ghim và lọc bình luận spam."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý bình luận', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <CommentForm
                    userOptions={userOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
