import { Grid, Stack } from '@mantine/core';

import type {
    TempleNotificationCampaignFormChange,
    TempleNotificationCampaignFormData,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import DateField from '@/shared/ui/forms/DateField/DateField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface CampaignScheduleSectionProps {
    value: TempleNotificationCampaignFormData;
    errors: Partial<Record<keyof TempleNotificationCampaignFormData, string>>;
    scheduleTypes: TempleNotificationCampaignFormProps['scheduleTypes'];
    statuses: TempleNotificationCampaignFormProps['statuses'];
    onChange: TempleNotificationCampaignFormChange;
}

export default function CampaignScheduleSection({
    value,
    errors,
    scheduleTypes,
    statuses,
    onChange,
}: CampaignScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.campaignSchedule')}
            description={t('cards.campaignScheduleDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            label={t('templeNotificationCampaign.scheduleType')}
                            placeholder={t('templeNotificationCampaign.scheduleTypePlaceholder')}
                            data={scheduleTypes}
                            value={value.schedule_type || null}
                            error={errors.schedule_type}
                            onChange={(nextValue) =>
                                onChange('schedule_type', nextValue ?? 'immediate')
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            label={t('templeNotificationCampaign.status')}
                            placeholder={t('templeNotificationCampaign.statusPlaceholder')}
                            data={statuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) =>
                                onChange('status', nextValue ?? 'draft')
                            }
                        />
                    </Grid.Col>

                    {value.schedule_type === 'scheduled' && (
                        <Grid.Col span={12}>
                            <DateField
                                mode="datetime"
                                required
                                label={t('templeNotificationCampaign.scheduledAt')}
                                placeholder={t('templeNotificationCampaign.scheduledAtPlaceholder')}
                                description={t('templeNotificationCampaign.scheduledAtHelper')}
                                value={value.scheduled_at}
                                onChange={(nextValue) =>
                                    onChange('scheduled_at', nextValue ?? '')
                                }
                                error={errors.scheduled_at}
                                dateTimePickerProps={{
                                    valueFormat: 'DD-MM-YYYY HH:mm',
                                    timePickerProps: {
                                        format: '24h',
                                    },
                                    clearable: true,
                                }}
                            />
                        </Grid.Col>
                    )}

                    {value.schedule_type === 'recurring' && (
                        <Grid.Col span={12}>
                            <TextField
                                required
                                label={t('templeNotificationCampaign.recurrencePattern')}
                                placeholder={t(
                                    'templeNotificationCampaign.recurrencePatternPlaceholder',
                                )}
                                description={t(
                                    'templeNotificationCampaign.recurrencePatternHelper',
                                )}
                                value={value.recurrence_pattern}
                                error={errors.recurrence_pattern}
                                onChange={(event) =>
                                    onChange('recurrence_pattern', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>
                    )}
                </Grid>
            </Stack>
        </SectionCard>
    );
}
