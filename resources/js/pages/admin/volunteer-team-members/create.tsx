import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerTeamMemberCreateProps } from '@/features/admin/volunteer-team-members/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerTeamMemberForm = lazy(
    () => import('@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm'),
);

export default function VolunteerTeamMemberCreate({ teamOptions, buddhistOptions, urls }: VolunteerTeamMemberCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Thành viên đội tình nguyện">
            <AppStack>
                <PageHeader
                    title="Thêm mới Thành viên đội tình nguyện"
                    description="Quản lý danh sách thành viên thuộc các đội tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành viên đội tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamMemberForm
                    teamOptions={teamOptions}
                    buddhistOptions={buddhistOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
