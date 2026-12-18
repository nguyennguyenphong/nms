import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { ExportTemplateShowProps } from '@/features/admin/export-templates/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const ExportTemplateForm = lazy(
    () => import('@/features/admin/export-templates/components/ExportTemplateForm'),
);

export default function ExportTemplateShow({ item, typeOptions, orientationOptions, paperSizeOptions, urls }: ExportTemplateShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Mẫu xuất dữ liệu`}>
            <AppStack>
                <PageHeader
                    title={String(item.name ?? 'Mẫu xuất dữ liệu')}
                    description="Quản lý các mẫu xuất file PDF, Excel và Word."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Mẫu xuất dữ liệu', href: urls.index },
                        { label: String(item.name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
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
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
