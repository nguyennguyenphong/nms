import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerAssignmentShowProps } from '@/features/admin/volunteer-assignments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerAssignmentForm = lazy(
    () => import('@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm'),
);

export default function VolunteerAssignmentShow({ item, teamOptions, eventOptions, buddhistOptions, statusOptions, urls }: VolunteerAssignmentShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Phân công tình nguyện`}>
            <AppStack>
                <PageHeader
                    title={String(item.task_description ?? 'Phân công tình nguyện')}
                    description="Phân công lịch trực và nhiệm vụ cho tình nguyện viên."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân công tình nguyện', href: urls.index },
                        { label: String(item.task_description ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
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
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
