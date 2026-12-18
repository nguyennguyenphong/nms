import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { CommentShowProps } from '@/features/admin/comments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const CommentForm = lazy(
    () => import('@/features/admin/comments/components/CommentForm'),
);

export default function CommentShow({ item, userOptions, urls }: CommentShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Quản lý bình luận`}>
            <AppStack>
                <PageHeader
                    title={String(item.content ?? 'Quản lý bình luận')}
                    description="Kiểm duyệt, ghim và lọc bình luận spam."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý bình luận', href: urls.index },
                        { label: String(item.content ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <CommentForm
                    item={item}
                    userOptions={userOptions}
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
