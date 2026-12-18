import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerAssignmentCreateProps } from '@/features/admin/volunteer-assignments/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerAssignmentForm = lazy(
    () => import('@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm'),
);

export default function VolunteerAssignmentCreate({ teamOptions, eventOptions, buddhistOptions, statusOptions, urls }: VolunteerAssignmentCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Phân công tình nguyện">
            <AppStack>
                <PageHeader
                    title="Thêm mới Phân công tình nguyện"
                    description="Phân công lịch trực và nhiệm vụ cho tình nguyện viên."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân công tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerAssignmentForm
                    teamOptions={teamOptions}
                    eventOptions={eventOptions}
                    buddhistOptions={buddhistOptions}
                    statusOptions={statusOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
