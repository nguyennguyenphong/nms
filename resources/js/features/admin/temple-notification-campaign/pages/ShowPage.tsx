import { lazy } from 'react';

import type {
    CampaignCategoryOption,
    CampaignTemplateOption,
    CampaignUrls,
    SelectOption,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleNotificationCampaignShowProps {
    item: TempleNotificationCampaign;
    categories: CampaignCategoryOption[];
    templates: CampaignTemplateOption[];
    statuses: SelectOption[];
    channels: SelectOption[];
    targetTypes: SelectOption[];
    scheduleTypes: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    urls: CampaignUrls & { update: string; deleteConfirmation: string };
}

const TempleNotificationCampaignForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/TempleNotificationCampaignForm'
        ),
);

export default function TempleNotificationCampaignShowPage({
    item,
    categories,
    templates,
    statuses,
    channels,
    targetTypes,
    scheduleTypes,
    subscriptionTypes,
    subscriptionFrequencies,
    urls,
}: TempleNotificationCampaignShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showNotificationCampaignTitle', {
                name: item.title,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNotificationCampaignTitle')}
                    description={t(
                        'pageHeader.templeNotificationCampaignDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationCampaign',
                            ),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <LazySection height={360}>
                    <TempleNotificationCampaignForm
                        item={item}
                        categories={categories}
                        templates={templates}
                        statuses={statuses}
                        channels={channels}
                        targetTypes={targetTypes}
                        scheduleTypes={scheduleTypes}
                        subscriptionTypes={subscriptionTypes}
                        subscriptionFrequencies={subscriptionFrequencies}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
