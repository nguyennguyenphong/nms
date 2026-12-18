import { Stack } from '@mantine/core';

import TempleHeroForm from '@/features/admin/temple-heroes/components/TempleHeroForm';
import type { TempleHeroShowProps } from '@/features/admin/temple-heroes/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleHeroShow({
    item,
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    urls,
}: TempleHeroShowProps) {
    return (
        <AdminLayout title="Chi tiết - Banner Hero">
            <Stack gap="md">
                <PageHeader
                    title={String(item.title ?? 'Banner Hero')}
                    description="Cấu hình linh động Hero Section trên website."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Banner Hero', href: urls.index },
                        { label: String(item.title ?? '#' + item.id) },
                    ]}
                />

                <TempleHeroForm
                    item={item}
                    menuOptions={menuOptions}
                    heroModeOptions={heroModeOptions}
                    sourceTypeOptions={sourceTypeOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
