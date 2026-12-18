import { Stack } from '@mantine/core';

import ExportTemplateForm from '@/features/admin/export-templates/components/ExportTemplateForm';
import type { ExportTemplateShowProps } from '@/features/admin/export-templates/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function ExportTemplateShow({ item, typeOptions, orientationOptions, paperSizeOptions, urls }: ExportTemplateShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Mẫu xuất dữ liệu`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.name ?? 'Mẫu xuất dữ liệu')}
                    description="Quản lý các mẫu xuất file PDF, Excel và Word."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Mẫu xuất dữ liệu', href: urls.index },
                        { label: String(item.name ?? '#' + item.id) },
                    ]}
                />

                <ExportTemplateForm
                    item={item}
                    typeOptions={typeOptions}
                    orientationOptions={orientationOptions}
                    paperSizeOptions={paperSizeOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
