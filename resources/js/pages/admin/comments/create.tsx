import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { CommentCreateProps } from '@/features/admin/comments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const CommentForm = lazy(
    () => import('@/features/admin/comments/components/CommentForm'),
);

export default function CommentCreate({ userOptions, urls }: CommentCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Quản lý bình luận">
            <AppStack>
                <PageHeader
                    title="Thêm mới Quản lý bình luận"
                    description="Kiểm duyệt, ghim và lọc bình luận spam."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý bình luận', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <CommentForm
                    userOptions={userOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
