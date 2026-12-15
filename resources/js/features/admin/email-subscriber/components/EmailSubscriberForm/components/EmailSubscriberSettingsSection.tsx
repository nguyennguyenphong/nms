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
    contentSubscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    locales: SelectOption[];
    onChange: EmailSubscriberFormChange;
}

export default function EmailSubscriberSettingsSection({
    value,
    errors,
    subscriptionTypes,
    contentSubscriptionTypes,
    subscriptionFrequencies,
    statuses,
    locales,
    onChange,
}: EmailSubscriberSettingsSectionProps) {
    const { t } = useTranslation();
    const isAllTypes = value.subscription_type === 'all';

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
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            label={t('emailSubscriber.subscriptionType')}
                            placeholder={t('emailSubscriber.subscriptionTypePlaceholder')}
                            data={subscriptionTypes}
                            value={value.subscription_type || null}
                            error={errors.subscription_type}
                            onChange={(nextValue) => {
                                const normalized = nextValue ?? 'all';
                                onChange('subscription_type', normalized);
                                if (normalized === 'all') {
                                    onChange('subscribed_types', []);
                                } else if (
                                    contentSubscriptionTypes.some(
                                        (option) => option.value === normalized,
                                    ) &&
                                    !value.subscribed_types.includes(normalized)
                                ) {
                                    onChange('subscribed_types', [
                                        ...value.subscribed_types,
                                        normalized,
                                    ]);
                                }
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <MultiSelectField
                            label={t('emailSubscriber.subscribedTypes')}
                            placeholder={
                                isAllTypes
                                    ? t('emailSubscriber.subscribedTypesAllHint')
                                    : t('emailSubscriber.subscribedTypesPlaceholder')
                            }
                            data={contentSubscriptionTypes}
                            value={isAllTypes ? [] : value.subscribed_types}
                            error={errors.subscribed_types}
                            disabled={isAllTypes}
                            searchable
                            clearable
                            onChange={(nextValues) =>
                                onChange('subscribed_types', nextValues)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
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

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <SelectField
                            required
                            label={t('emailSubscriber.locale')}
                            placeholder={t('emailSubscriber.localePlaceholder')}
                            data={locales}
                            value={value.locale || null}
                            error={errors.locale}
                            onChange={(nextValue) =>
                                onChange('locale', nextValue ?? 'vi')
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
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
