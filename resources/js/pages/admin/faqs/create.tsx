import { Stack } from '@mantine/core';

import FaqForm from '@/features/admin/faqs/components/FaqForm';
import type { FaqCreateProps } from '@/features/admin/faqs/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function FaqCreate({ categoryOptions, urls }: FaqCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Câu hỏi thường gặp (FAQ)">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Câu hỏi thường gặp (FAQ)"
                    description="Quản lý các câu hỏi và giải đáp thắc mắc."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Câu hỏi thường gặp (FAQ)', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <FaqForm
                    categoryOptions={categoryOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
