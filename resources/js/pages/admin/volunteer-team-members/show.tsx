import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerTeamMemberShowProps } from '@/features/admin/volunteer-team-members/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerTeamMemberForm = lazy(
    () => import('@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm'),
);

export default function VolunteerTeamMemberShow({ item, teamOptions, buddhistOptions, urls }: VolunteerTeamMemberShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Thành viên đội tình nguyện`}>
            <AppStack>
                <PageHeader
                    title={String(item.buddhist_name ?? 'Thành viên đội tình nguyện')}
                    description="Quản lý danh sách thành viên thuộc các đội tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành viên đội tình nguyện', href: urls.index },
                        { label: String(item.buddhist_name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamMemberForm
                    item={item}
                    teamOptions={teamOptions}
                    buddhistOptions={buddhistOptions}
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
