import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleTagCreateProps } from '@/features/admin/temple-tags/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleTagForm = lazy(
    () => import('@/features/admin/temple-tags/components/TempleTagForm'),
);

export default function TempleTagCreate({ urls }: TempleTagCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thẻ nội dung (Tags)">
            <AppStack>
                <PageHeader
                    title="Thêm mới Thẻ nội dung (Tags)"
                    description="Quản lý các thẻ phân loại bài viết và sự kiện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thẻ nội dung (Tags)', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <TempleTagForm
                    
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
