import { lazy } from 'react';

import type { VolunteerTeamMemberShowProps } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerTeamMemberForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/VolunteerTeamMemberForm'
        ),
);

export default function VolunteerTeamMembersShowPage(
    props: VolunteerTeamMemberShowProps,
) {
    const { t } = useTranslation();
    const label = props.item.buddhist_name || `#${props.item.id}`;

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamMembersDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={label}
                    description={t(
                        'pageHeader.volunteerTeamMembersDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerTeamMembers',
                            ),
                            href: props.urls.index,
                        },
                        { label },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerTeamMemberForm
                        item={props.item}
                        teamOptions={props.teamOptions}
                        buddhistOptions={props.buddhistOptions}
                        selectOptionsUrl={props.urls.selectOptions}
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
