import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { ExportTemplateCreateProps } from '@/features/admin/export-templates/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const ExportTemplateForm = lazy(
    () => import('@/features/admin/export-templates/components/ExportTemplateForm'),
);

export default function ExportTemplateCreate({ typeOptions, orientationOptions, paperSizeOptions, urls }: ExportTemplateCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Mẫu xuất dữ liệu">
            <AppStack>
                <PageHeader
                    title="Thêm mới Mẫu xuất dữ liệu"
                    description="Quản lý các mẫu xuất file PDF, Excel và Word."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Mẫu xuất dữ liệu', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <ExportTemplateForm
                    typeOptions={typeOptions}
                    orientationOptions={orientationOptions}
                    paperSizeOptions={paperSizeOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
