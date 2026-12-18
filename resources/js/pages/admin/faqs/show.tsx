import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { FaqShowProps } from '@/features/admin/faqs/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqForm = lazy(
    () => import('@/features/admin/faqs/components/FaqForm'),
);

export default function FaqShow({ item, categoryOptions, urls }: FaqShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Câu hỏi thường gặp (FAQ)`}>
            <AppStack>
                <PageHeader
                    title={String(item.question ?? 'Câu hỏi thường gặp (FAQ)')}
                    description="Quản lý các câu hỏi và giải đáp thắc mắc."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Câu hỏi thường gặp (FAQ)', href: urls.index },
                        { label: String(item.question ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <FaqForm
                    item={item}
                    categoryOptions={categoryOptions}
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
