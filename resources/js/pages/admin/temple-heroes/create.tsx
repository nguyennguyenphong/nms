import { Stack } from '@mantine/core';

import TempleHeroForm from '@/features/admin/temple-heroes/components/TempleHeroForm';
import type { TempleHeroCreateProps } from '@/features/admin/temple-heroes/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleHeroCreate({
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    urls,
}: TempleHeroCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Banner Hero">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Banner Hero"
                    description="Cấu hình linh động Hero Section trên website (hình nền & chữ, nền màu & chữ, Marquee, Carousel)."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Banner Hero', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleHeroForm
                    menuOptions={menuOptions}
                    heroModeOptions={heroModeOptions}
                    sourceTypeOptions={sourceTypeOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
