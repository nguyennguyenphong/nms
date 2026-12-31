import { lazy } from 'react';

import type {
    CampaignCategoryOption,
    CampaignTemplateOption,
    CampaignUrls,
    SelectOption,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleNotificationCampaignCreateProps {
    categories: CampaignCategoryOption[];
    templates: CampaignTemplateOption[];
    statuses: SelectOption[];
    channels: SelectOption[];
    targetTypes: SelectOption[];
    scheduleTypes: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    urls: CampaignUrls & { store: string };
}

const TempleNotificationCampaignForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/TempleNotificationCampaignForm'
        ),
);

export default function TempleNotificationCampaignCreatePage({
    categories,
    templates,
    statuses,
    channels,
    targetTypes,
    scheduleTypes,
    subscriptionTypes,
    subscriptionFrequencies,
    urls,
}: TempleNotificationCampaignCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.notificationsCreate')}>
            <AppStack>
                <PageHeader
                    title={t(
                        'pageHeader.templeNotificationCampaignCreateTitle',
                    )}
                    description={t(
                        'pageHeader.templeNotificationCampaignCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationCampaign',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleNotificationCampaign',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <TempleNotificationCampaignForm
                        categories={categories}
                        templates={templates}
                        statuses={statuses}
                        channels={channels}
                        targetTypes={targetTypes}
                        scheduleTypes={scheduleTypes}
                        subscriptionTypes={subscriptionTypes}
                        subscriptionFrequencies={subscriptionFrequencies}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
