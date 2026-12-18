import { Stack } from '@mantine/core';

import TempleAchievementForm from '@/features/admin/temple-achievements/components/TempleAchievementForm';
import type { TempleAchievementShowProps } from '@/features/admin/temple-achievements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleAchievementShow({ item, urls }: TempleAchievementShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thành tựu chùa`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.achievement_name ?? 'Thành tựu chùa')}
                    description="Quản lý các thành tựu và cột mốc phát triển."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành tựu chùa', href: urls.index },
                        { label: String(item.achievement_name ?? '#' + item.id) },
                    ]}
                />

                <TempleAchievementForm
                    item={item}
                    
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
