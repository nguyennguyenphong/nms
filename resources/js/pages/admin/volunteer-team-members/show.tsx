import { Stack } from '@mantine/core';

import VolunteerTeamMemberForm from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm';
import type { VolunteerTeamMemberShowProps } from '@/features/admin/volunteer-team-members/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerTeamMemberShow({ item, teamOptions, buddhistOptions, urls }: VolunteerTeamMemberShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thành viên đội tình nguyện`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.buddhist_name ?? 'Thành viên đội tình nguyện')}
                    description="Quản lý danh sách thành viên thuộc các đội tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành viên đội tình nguyện', href: urls.index },
                        { label: String(item.buddhist_name ?? '#' + item.id) },
                    ]}
                />

                <VolunteerTeamMemberForm
                    item={item}
                    teamOptions={teamOptions}
                    buddhistOptions={buddhistOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
