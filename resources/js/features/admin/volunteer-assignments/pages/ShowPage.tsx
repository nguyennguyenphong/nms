import { lazy } from 'react';

import type { VolunteerAssignmentShowProps } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const VolunteerAssignmentForm = lazy(
    () =>
        import(
            '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/VolunteerAssignmentForm'
        ),
);

export default function VolunteerAssignmentsShowPage(
    props: VolunteerAssignmentShowProps,
) {
    const { t } = useTranslation();
    const label = props.item.task_description || `#${props.item.id}`;

    return (
        <AdminLayout title={t('pageHeader.volunteerAssignmentsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={label}
                    description={t(
                        'pageHeader.volunteerAssignmentsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerAssignments',
                            ),
                            href: props.urls.index,
                        },
                        { label },
                    ]}
                />

                <LazySection height={360}>
                    <VolunteerAssignmentForm
                        item={props.item}
                        teamOptions={props.teamOptions}
                        eventOptions={props.eventOptions}
                        buddhistOptions={props.buddhistOptions}
                        statusOptions={props.statusOptions}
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
