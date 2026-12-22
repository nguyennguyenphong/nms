import { lazy } from 'react';

import type { VolunteerTeamShowProps } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerTeamForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-teams/components/VolunteerTeamForm'
        ),
);

export default function VolunteerTeamsShow(props: VolunteerTeamShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={props.item.team_name}
                    description={t(
                        'pageHeader.volunteerTeamsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.volunteerTeams'),
                            href: props.urls.index,
                        },
                        { label: props.item.team_name },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamForm
                        item={props.item}
                        leaderOptions={props.leaderOptions}
                        leaderOptionsUrl={props.urls.leaderOptions}
                        actionUrl={props.urls.update}
                        cancelUrl={props.urls.index}
                        deleteConfirmationUrl={props.urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
