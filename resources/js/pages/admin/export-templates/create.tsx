import { Stack } from '@mantine/core';

import ExportTemplateForm from '@/features/admin/export-templates/components/ExportTemplateForm';
import type { ExportTemplateCreateProps } from '@/features/admin/export-templates/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function ExportTemplateCreate({ typeOptions, orientationOptions, paperSizeOptions, urls }: ExportTemplateCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Mẫu xuất dữ liệu">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Mẫu xuất dữ liệu"
                    description="Quản lý các mẫu xuất file PDF, Excel và Word."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Mẫu xuất dữ liệu', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <ExportTemplateForm
                    typeOptions={typeOptions}
                    orientationOptions={orientationOptions}
                    paperSizeOptions={paperSizeOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
