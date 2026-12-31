import { lazy } from 'react';

import type { TempleWebAnnouncementShowProps } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleWebAnnouncementForm = lazy(
    () =>
        import(
            '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/TempleWebAnnouncementForm'
        ),
);

export default function TempleWebAnnouncementsShowPage(
    props: TempleWebAnnouncementShowProps,
) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeWebAnnouncementsDetailTitle')}>
            <AppStack gap="md">
                <PageHeader
                    title={props.item.title}
                    description={t(
                        'pageHeader.templeWebAnnouncementsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeWebAnnouncements',
                            ),
                            href: props.urls.index,
                        },
                        { label: props.item.title },
                    ]}
                />

                <LazySection height={480}>
                    <TempleWebAnnouncementForm
                        item={props.item}
                        announcementTypeOptions={props.announcementTypeOptions}
                        displayChannelOptions={props.displayChannelOptions}
                        audienceTypeOptions={props.audienceTypeOptions}
                        priorityOptions={props.priorityOptions}
                        statusOptions={props.statusOptions}
                        roleOptions={props.roleOptions}
                        userOptions={props.userOptions}
                        actionUrl={props.urls.update}
                        cancelUrl={props.urls.index}
                        audienceOptionsUrl={props.urls.audienceOptions}
                        dispatchUrl={props.urls.dispatch}
                        deleteConfirmationUrl={props.urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
