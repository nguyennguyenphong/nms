import { lazy } from 'react';

import type { TempleHeroCreateProps } from '@/features/admin/temple-heroes/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection } from '@/shared/ui';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleHeroForm = lazy(
    () => import('@/features/admin/temple-heroes/components/TempleHeroForm/TempleHeroForm'),
);

export default function TempleHeroCreate({
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    urls,
}: TempleHeroCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Banner Hero">
            <AppStack>
                <PageHeader
                    title="Thêm mới Banner Hero"
                    description="Cấu hình linh động Hero Section trên website (hình nền & chữ, nền màu & chữ, Marquee, Carousel)."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Banner Hero', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={420}>
                    <TempleHeroForm
                        menuOptions={menuOptions}
                        heroModeOptions={heroModeOptions}
                        sourceTypeOptions={sourceTypeOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
