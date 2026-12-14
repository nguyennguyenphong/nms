import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import CampaignAudienceSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignAudienceSection';
import CampaignInformationSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignInformationSection';
import CampaignMetricsSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignMetricsSection';
import CampaignScheduleSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignScheduleSection';
import useTempleNotificationCampaignForm from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/hooks/useTempleNotificationCampaignForm';
import type { TempleNotificationCampaignFormProps } from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleNotificationCampaignForm({
    item,
    categories,
    templates,
    statuses,
    channels,
    targetTypes,
    scheduleTypes,
    subscriptionTypes,
    subscriptionFrequencies,
    indexUrl,
    actionUrl,
    deleteUrl,
}: TempleNotificationCampaignFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleNotificationCampaignForm({ item, actionUrl });

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                {item && <CampaignMetricsSection item={item} />}

                <CampaignInformationSection
                    value={form.data}
                    errors={form.errors}
                    categories={categories}
                    templates={templates}
                    channels={channels}
                    onChange={(field, value) => form.setData(field, value)}
                />

                <CampaignAudienceSection
                    value={form.data}
                    errors={form.errors as Partial<Record<string, string>>}
                    targetTypes={targetTypes}
                    subscriptionTypes={subscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    onChange={(field, value) => form.setData(field, value)}
                />

                <CampaignScheduleSection
                    value={form.data}
                    errors={form.errors}
                    scheduleTypes={scheduleTypes}
                    statuses={statuses}
                    onChange={(field, value) => form.setData(field, value)}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.cancel') }}
                    save={{
                        label: item ? t('actions.update') : t('actions.create'),
                        loading: form.processing,
                    }}
                    delete={{
                        show: Boolean(item && deleteUrl),
                        label: t('actions.delete'),
                        onClick: () => {
                            if (deleteUrl) {
                                router.visit(deleteUrl);
                            }
                        },
                    }}
                />
            </Stack>
        </form>
    );
}
