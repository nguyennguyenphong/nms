import { Stack } from '@mantine/core';

import TempleMenuForm from '@/features/admin/temple-menus/components/TempleMenuForm';
import type { TempleMenuShowProps } from '@/features/admin/temple-menus/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleMenuShow({ item, guardOptions, visibilityOptions, typeOptions, targetOptions, parentOptions, urls }: TempleMenuShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Menu hệ thống`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.title ?? 'Menu hệ thống')}
                    description="Quản lý cấu trúc menu quản trị và menu website."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Menu hệ thống', href: urls.index },
                        { label: String(item.title ?? '#' + item.id) },
                    ]}
                />

                <TempleMenuForm
                    item={item}
                    guardOptions={guardOptions}
                    visibilityOptions={visibilityOptions}
                    typeOptions={typeOptions}
                    targetOptions={targetOptions}
                    parentOptions={parentOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
