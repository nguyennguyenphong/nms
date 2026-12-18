import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleAchievementCreateProps } from '@/features/admin/temple-achievements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleAchievementForm = lazy(
    () => import('@/features/admin/temple-achievements/components/TempleAchievementForm'),
);

export default function TempleAchievementCreate({ urls }: TempleAchievementCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thành tựu chùa">
            <AppStack>
                <PageHeader
                    title="Thêm mới Thành tựu chùa"
                    description="Quản lý các thành tựu và cột mốc phát triển."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành tựu chùa', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <TempleAchievementForm
                    
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
