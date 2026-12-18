import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleTagShowProps } from '@/features/admin/temple-tags/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleTagForm = lazy(
    () => import('@/features/admin/temple-tags/components/TempleTagForm'),
);

export default function TempleTagShow({ item, urls }: TempleTagShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thẻ nội dung (Tags)`}>
            <AppStack>
                <PageHeader
                    title={String(item.name ?? 'Thẻ nội dung (Tags)')}
                    description="Quản lý các thẻ phân loại bài viết và sự kiện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thẻ nội dung (Tags)', href: urls.index },
                        { label: String(item.name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleTagForm
                    item={item}
                    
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
