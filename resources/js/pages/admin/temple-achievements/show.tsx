import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { TempleAchievementShowProps } from '@/features/admin/temple-achievements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleAchievementForm = lazy(
    () => import('@/features/admin/temple-achievements/components/TempleAchievementForm'),
);

export default function TempleAchievementShow({ item, urls }: TempleAchievementShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thành tựu chùa`}>
            <AppStack>
                <PageHeader
                    title={String(item.achievement_name ?? 'Thành tựu chùa')}
                    description="Quản lý các thành tựu và cột mốc phát triển."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành tựu chùa', href: urls.index },
                        { label: String(item.achievement_name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleAchievementForm
                    item={item}
                    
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
