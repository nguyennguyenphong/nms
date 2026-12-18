import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerTeamCreateProps } from '@/features/admin/volunteer-teams/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerTeamForm = lazy(
    () => import('@/features/admin/volunteer-teams/components/VolunteerTeamForm'),
);

export default function VolunteerTeamCreate({ leaderOptions, urls }: VolunteerTeamCreateProps) {
    return (
        <AdminLayout title="Thêm mới - Đội tình nguyện">
            <AppStack>
                <PageHeader
                    title="Thêm mới Đội tình nguyện"
                    description="Quản lý các đội, ban công quả tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đội tình nguyện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamForm
                    leaderOptions={leaderOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
