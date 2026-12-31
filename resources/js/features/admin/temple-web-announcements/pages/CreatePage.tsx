import { lazy } from 'react';

import type { TempleWebAnnouncementCreateProps } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleWebAnnouncementForm = lazy(
    () =>
        import(
            '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/TempleWebAnnouncementForm'
        ),
);

export default function TempleWebAnnouncementsCreatePage(
    props: TempleWebAnnouncementCreateProps,
) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeWebAnnouncementsCreateTitle')}>
            <AppStack gap="md">
                <PageHeader
                    title={t('pageHeader.templeWebAnnouncementsCreateTitle')}
                    description={t(
                        'pageHeader.templeWebAnnouncementsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeWebAnnouncements',
                            ),
                            href: props.urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={480}>
                    <TempleWebAnnouncementForm
                        announcementTypeOptions={props.announcementTypeOptions}
                        displayChannelOptions={props.displayChannelOptions}
                        audienceTypeOptions={props.audienceTypeOptions}
                        priorityOptions={props.priorityOptions}
                        statusOptions={props.statusOptions}
                        roleOptions={props.roleOptions}
                        userOptions={props.userOptions}
                        actionUrl={props.urls.store}
                        cancelUrl={props.urls.index}
                        audienceOptionsUrl={props.urls.audienceOptions}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
