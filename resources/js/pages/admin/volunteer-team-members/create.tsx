import { Stack } from '@mantine/core';

import VolunteerTeamMemberForm from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm';
import type { VolunteerTeamMemberCreateProps } from '@/features/admin/volunteer-team-members/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerTeamMemberCreate({ teamOptions, buddhistOptions, urls }: VolunteerTeamMemberCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thành viên đội tình nguyện">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Thành viên đội tình nguyện"
                    description="Quản lý danh sách thành viên thuộc các đội tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành viên đội tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <VolunteerTeamMemberForm
                    teamOptions={teamOptions}
                    buddhistOptions={buddhistOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
