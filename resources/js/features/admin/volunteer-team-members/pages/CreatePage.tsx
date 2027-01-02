import { lazy } from 'react';

import type { VolunteerTeamMemberCreateProps } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerTeamMemberForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/VolunteerTeamMemberForm'
        ),
);

export default function VolunteerTeamMembersCreatePage(
    props: VolunteerTeamMemberCreateProps,
) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamMembersCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerTeamMembersCreateTitle')}
                    description={t(
                        'pageHeader.volunteerTeamMembersCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerTeamMembers',
                            ),
                            href: props.urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamMemberForm
                        teamOptions={props.teamOptions}
                        buddhistOptions={props.buddhistOptions}
                        selectOptionsUrl={props.urls.selectOptions}
                        actionUrl={props.urls.store}
                        cancelUrl={props.urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
