import { Grid, Stack } from '@mantine/core';

import type {
    TempleNotificationCampaignFormChange,
    TempleNotificationCampaignFormData,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface CampaignAudienceSectionProps {
    value: TempleNotificationCampaignFormData;
    errors: Partial<Record<string, string>>;
    targetTypes: TempleNotificationCampaignFormProps['targetTypes'];
    subscriptionTypes: TempleNotificationCampaignFormProps['subscriptionTypes'];
    subscriptionFrequencies: TempleNotificationCampaignFormProps['subscriptionFrequencies'];
    onChange: TempleNotificationCampaignFormChange;
}

export default function CampaignAudienceSection({
    value,
    errors,
    targetTypes,
    subscriptionTypes,
    subscriptionFrequencies,
    onChange,
}: CampaignAudienceSectionProps) {
    const { t } = useTranslation();

    const isSegment = value.target_type === 'segment';

    function updateSegmentField<
        K extends keyof TempleNotificationCampaignFormData['segment_filter'],
    >(field: K, nextValue: TempleNotificationCampaignFormData['segment_filter'][K]) {
        onChange('segment_filter', {
            ...value.segment_filter,
            [field]: nextValue,
        });
    }

    return (
        <SectionCard
            title={t('cards.campaignAudience')}
            description={t('cards.campaignAudienceDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            required
                            label={t('templeNotificationCampaign.targetType')}
                            placeholder={t('templeNotificationCampaign.targetTypePlaceholder')}
                            data={targetTypes}
                            value={value.target_type || null}
                            error={errors.target_type}
                            onChange={(nextValue) =>
                                onChange('target_type', nextValue ?? 'none')
                            }
                        />
                    </Grid.Col>

                    {isSegment && (
                        <>
                            <Grid.Col span={{ base: 12, md: 6 }}>
                                <AppCombobox
                                    label={t('templeNotificationCampaign.subscriptionType')}
                                    placeholder={t(
                                        'templeNotificationCampaign.subscriptionTypePlaceholder',
                                    )}
                                    data={subscriptionTypes}
                                    value={value.segment_filter.subscription_type || null}
                                    error={
                                        errors['segment_filter.subscription_type'] ??
                                        errors.segment_filter
                                    }
                                    onChange={(nextValue) =>
                                        updateSegmentField(
                                            'subscription_type',
                                            nextValue ?? '',
                                        )
                                    }
                                    clearable
                                />
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 6 }}>
                                <AppCombobox
                                    label={t('templeNotificationCampaign.frequency')}
                                    placeholder={t(
                                        'templeNotificationCampaign.frequencyPlaceholder',
                                    )}
                                    data={subscriptionFrequencies}
                                    value={value.segment_filter.frequency || null}
                                    error={errors['segment_filter.frequency']}
                                    onChange={(nextValue) =>
                                        updateSegmentField('frequency', nextValue ?? '')
                                    }
                                    clearable
                                />
                            </Grid.Col>

                            <Grid.Col span={12}>
                                <SwitchField
                                    label={t('templeNotificationCampaign.buddhistOnly')}
                                    checked={value.segment_filter.buddhist_only}
                                    onChange={(event) =>
                                        updateSegmentField(
                                            'buddhist_only',
                                            event.currentTarget.checked,
                                        )
                                    }
                                />
                            </Grid.Col>
                        </>
                    )}
                </Grid>
            </Stack>
        </SectionCard>
    );
}
