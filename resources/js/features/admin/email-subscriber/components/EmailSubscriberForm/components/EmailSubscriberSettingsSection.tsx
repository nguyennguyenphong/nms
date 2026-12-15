import { Grid, Stack } from '@mantine/core';

import type {
    EmailSubscriberFormChange,
    EmailSubscriberFormData,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import type { SelectOption } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import MultiSelectField from '@/shared/ui/forms/MultiSelectField';
import SelectField from '@/shared/ui/forms/SelectField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface EmailSubscriberSettingsSectionProps {
    value: EmailSubscriberFormData;
    errors: Partial<Record<keyof EmailSubscriberFormData, string>>;
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    onChange: EmailSubscriberFormChange;
}

export default function EmailSubscriberSettingsSection({
    value,
    errors,
    subscriptionTypes,
    subscriptionFrequencies,
    statuses,
    onChange,
}: EmailSubscriberSettingsSectionProps) {
    const { t } = useTranslation();

    const handleSubscriptionTypesChange = (nextValues: string[]) => {
        if (nextValues.length === 0) {
            onChange('subscription_type', ['all']);
            return;
        }

        const hadAll = value.subscription_type.includes('all');
        const hasAll = nextValues.includes('all');

        if (hasAll && !hadAll) {
            onChange('subscription_type', ['all']);
            return;
        }

        if (hasAll && nextValues.length > 1) {
            onChange(
                'subscription_type',
                nextValues.filter((item) => item !== 'all'),
            );
            return;
        }

        onChange('subscription_type', nextValues);
    };

    return (
        <SectionCard
            title={t('cards.emailSubscriberSettings')}
            description={t('cards.emailSubscriberSettingsDescription')}
        >
            <Stack gap="md">
                <FeedbackAlert
                    color="blue"
                    icon={<Icon name="infoCircle" size={18} />}
                    title={t('emailSubscriber.frequencyNoticeTitle')}
                >
                    {t('emailSubscriber.frequencyNotice')}
                </FeedbackAlert>

                <Grid>
                    <Grid.Col span={{ base: 12, md: 12 }}>
                        <MultiSelectField
                            required
                            label={t('emailSubscriber.subscriptionType')}
                            placeholder={t('emailSubscriber.subscriptionTypePlaceholder')}
                            data={subscriptionTypes}
                            value={value.subscription_type}
                            error={errors.subscription_type}
                            searchable
                            clearable
                            onChange={handleSubscriptionTypesChange}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            label={t('emailSubscriber.frequency')}
                            placeholder={t('emailSubscriber.frequencyPlaceholder')}
                            data={subscriptionFrequencies}
                            value={value.frequency || null}
                            error={errors.frequency}
                            onChange={(nextValue) =>
                                onChange('frequency', nextValue ?? 'weekly')
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            label={t('emailSubscriber.status')}
                            placeholder={t('emailSubscriber.statusPlaceholder')}
                            data={statuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) =>
                                onChange('status', nextValue ?? 'active')
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
