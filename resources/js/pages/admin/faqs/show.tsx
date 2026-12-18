import { Stack } from '@mantine/core';

import FaqForm from '@/features/admin/faqs/components/FaqForm';
import type { FaqShowProps } from '@/features/admin/faqs/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function FaqShow({ item, categoryOptions, urls }: FaqShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Câu hỏi thường gặp (FAQ)`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.question ?? 'Câu hỏi thường gặp (FAQ)')}
                    description="Quản lý các câu hỏi và giải đáp thắc mắc."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Câu hỏi thường gặp (FAQ)', href: urls.index },
                        { label: String(item.question ?? '#' + item.id) },
                    ]}
                />

                <FaqForm
                    item={item}
                    categoryOptions={categoryOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
