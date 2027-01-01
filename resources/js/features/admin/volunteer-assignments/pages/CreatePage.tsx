import { lazy } from 'react';

import type { VolunteerAssignmentCreateProps } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerAssignmentForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/VolunteerAssignmentForm'
        ),
);

export default function VolunteerAssignmentsCreatePage(
    props: VolunteerAssignmentCreateProps,
) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.volunteerAssignmentsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerAssignmentsCreateTitle')}
                    description={t(
                        'pageHeader.volunteerAssignmentsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerAssignments',
                            ),
                            href: props.urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerAssignmentForm
                        teamOptions={props.teamOptions}
                        eventOptions={props.eventOptions}
                        buddhistOptions={props.buddhistOptions}
                        statusOptions={props.statusOptions}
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
