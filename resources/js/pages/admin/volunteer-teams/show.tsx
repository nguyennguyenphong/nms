import { Stack } from '@mantine/core';

import VolunteerTeamForm from '@/features/admin/volunteer-teams/components/VolunteerTeamForm';
import type { VolunteerTeamShowProps } from '@/features/admin/volunteer-teams/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerTeamShow({ item, leaderOptions, urls }: VolunteerTeamShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Đội tình nguyện`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.team_name ?? 'Đội tình nguyện')}
                    description="Quản lý các đội, ban công quả tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đội tình nguyện', href: urls.index },
                        { label: String(item.team_name ?? '#' + item.id) },
                    ]}
                />

                <VolunteerTeamForm
                    item={item}
                    leaderOptions={leaderOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
