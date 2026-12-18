import { Stack } from '@mantine/core';

import VolunteerTeamForm from '@/features/admin/volunteer-teams/components/VolunteerTeamForm';
import type { VolunteerTeamCreateProps } from '@/features/admin/volunteer-teams/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerTeamCreate({ leaderOptions, urls }: VolunteerTeamCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Đội tình nguyện">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Đội tình nguyện"
                    description="Quản lý các đội, ban công quả tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đội tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <VolunteerTeamForm
                    leaderOptions={leaderOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
