import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import CampaignAudienceSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignAudienceSection';
import CampaignInformationSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignInformationSection';
import CampaignMetricsSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignMetricsSection';
import CampaignScheduleSection from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignScheduleSection';
import useTempleNotificationCampaignForm from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/hooks/useTempleNotificationCampaignForm';
import type {
    TempleNotificationCampaignFormChange,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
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

    const handleFieldChange: TempleNotificationCampaignFormChange = (field, value) => {
        form.setData((prev) => ({
            ...prev,
            [field]: value,
        }));
    };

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
                    onChange={handleFieldChange}
                />

                <CampaignAudienceSection
                    value={form.data}
                    errors={form.errors as Partial<Record<string, string>>}
                    targetTypes={targetTypes}
                    subscriptionTypes={subscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    onChange={handleFieldChange}
                />

                <CampaignScheduleSection
                    value={form.data}
                    errors={form.errors}
                    scheduleTypes={scheduleTypes}
                    statuses={statuses}
                    onChange={handleFieldChange}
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
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
