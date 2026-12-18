import { Stack } from '@mantine/core';

import CommentForm from '@/features/admin/comments/components/CommentForm';
import type { CommentShowProps } from '@/features/admin/comments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function CommentShow({ item, userOptions, urls }: CommentShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Quản lý bình luận`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.content ?? 'Quản lý bình luận')}
                    description="Kiểm duyệt, ghim và lọc bình luận spam."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý bình luận', href: urls.index },
                        { label: String(item.content ?? '#' + item.id) },
                    ]}
                />

                <CommentForm
                    item={item}
                    userOptions={userOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
