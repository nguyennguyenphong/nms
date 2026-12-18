import { Stack } from '@mantine/core';

import TempleAchievementForm from '@/features/admin/temple-achievements/components/TempleAchievementForm';
import type { TempleAchievementCreateProps } from '@/features/admin/temple-achievements/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleAchievementCreate({ urls }: TempleAchievementCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thành tựu chùa">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Thành tựu chùa"
                    description="Quản lý các thành tựu và cột mốc phát triển."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành tựu chùa', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <TempleAchievementForm
                    
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
