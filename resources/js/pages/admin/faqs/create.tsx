import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { FaqCreateProps } from '@/features/admin/faqs/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqForm = lazy(
    () => import('@/features/admin/faqs/components/FaqForm'),
);

export default function FaqCreate({ categoryOptions, urls }: FaqCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Câu hỏi thường gặp (FAQ)">
            <AppStack>
                <PageHeader
                    title="Thêm mới Câu hỏi thường gặp (FAQ)"
                    description="Quản lý các câu hỏi và giải đáp thắc mắc."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Câu hỏi thường gặp (FAQ)', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <FaqForm
                    categoryOptions={categoryOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
