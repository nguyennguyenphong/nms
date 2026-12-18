import { lazy } from 'react';
import { AppStack } from '@/shared/ui';

import type { VolunteerTeamShowProps } from '@/features/admin/volunteer-teams/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerTeamForm = lazy(
    () => import('@/features/admin/volunteer-teams/components/VolunteerTeamForm'),
);

export default function VolunteerTeamShow({ item, leaderOptions, urls }: VolunteerTeamShowProps) {
    return (
        <AdminLayout title={`Chi tiết - Đội tình nguyện`}>
            <AppStack>
                <PageHeader
                    title={String(item.team_name ?? 'Đội tình nguyện')}
                    description="Quản lý các đội, ban công quả tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đội tình nguyện', href: urls.index },
                        { label: String(item.team_name ?? '#' + item.id) },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamForm
                    item={item}
                    leaderOptions={leaderOptions}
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
