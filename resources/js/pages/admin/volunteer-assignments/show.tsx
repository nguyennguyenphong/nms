import { Stack } from '@mantine/core';

import VolunteerAssignmentForm from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm';
import type { VolunteerAssignmentShowProps } from '@/features/admin/volunteer-assignments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function VolunteerAssignmentShow({ item, teamOptions, eventOptions, buddhistOptions, statusOptions, urls }: VolunteerAssignmentShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Phân công tình nguyện`}>
            <Stack gap="md">
                <PageHeader
                    title={String(item.task_description ?? 'Phân công tình nguyện')}
                    description="Phân công lịch trực và nhiệm vụ cho tình nguyện viên."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân công tình nguyện', href: urls.index },
                        { label: String(item.task_description ?? '#' + item.id) },
                    ]}
                />

                <VolunteerAssignmentForm
                    item={item}
                    teamOptions={teamOptions}
                    eventOptions={eventOptions}
                    buddhistOptions={buddhistOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    method="put"
                />
            </Stack>
        </AdminLayout>
    );
}
