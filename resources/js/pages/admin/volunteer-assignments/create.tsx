import { Stack } from '@mantine/core';

import VolunteerAssignmentForm from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm';
import type { VolunteerAssignmentCreateProps } from '@/features/admin/volunteer-assignments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerAssignmentCreate({ teamOptions, eventOptions, buddhistOptions, statusOptions, urls }: VolunteerAssignmentCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Phân công tình nguyện">
            <Stack gap="md">
                <PageHeader
                    title="Thêm mới Phân công tình nguyện"
                    description="Phân công lịch trực và nhiệm vụ cho tình nguyện viên."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân công tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <VolunteerAssignmentForm
                    teamOptions={teamOptions}
                    eventOptions={eventOptions}
                    buddhistOptions={buddhistOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
            </Stack>
        </AdminLayout>
    );
}
