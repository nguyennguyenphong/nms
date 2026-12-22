import { lazy } from 'react';

import type { VolunteerTeamCreateProps } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerTeamForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-teams/components/VolunteerTeamForm'
        ),
);

export default function VolunteerTeamsCreate(props: VolunteerTeamCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerTeamsCreateTitle')}
                    description={t(
                        'pageHeader.volunteerTeamsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.volunteerTeams'),
                            href: props.urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamForm
                        leaderOptions={props.leaderOptions}
                        leaderOptionsUrl={props.urls.leaderOptions}
                        actionUrl={props.urls.store}
                        cancelUrl={props.urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
