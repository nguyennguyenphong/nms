import { Grid, Stack } from '@mantine/core';

import type {
    TempleNotificationTemplateFormChange,
    TempleNotificationTemplateFormData,
    TempleNotificationTemplateFormProps,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TemplateInformationSectionProps {
    value: TempleNotificationTemplateFormData;
    errors: Partial<Record<keyof TempleNotificationTemplateFormData, string>>;
    channels: TempleNotificationTemplateFormProps['channels'];
    usedChannels: string[];
    onChange: TempleNotificationTemplateFormChange;
}

export default function TemplateInformationSection({
    value,
    errors,
    channels,
    usedChannels,
    onChange,
}: TemplateInformationSectionProps) {
    const { t } = useTranslation();

    const channelOptions = channels.map((option) => ({
        value: option.value,
        label: option.label,
        disabled: usedChannels.includes(option.value) && option.value !== value.channel,
    }));

    return (
        <SectionCard
            title={t('cards.templateInformation')}
            description={t('cards.templateInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            autoFocus
                            label={t('templeNotificationTemplate.name')}
                            placeholder={t('templeNotificationTemplate.namePlaceholder')}
                            value={value.name}
                            error={errors.name}
                            onChange={(event) =>
                                onChange('name', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            label={t('templeNotificationTemplate.channel')}
                            placeholder={t('templeNotificationTemplate.channelPlaceholder')}
                            description={t('templeNotificationTemplate.channelHelper')}
                            data={channelOptions}
                            value={value.channel || null}
                            error={errors.channel}
                            onChange={(nextValue) =>
                                onChange('channel', nextValue ?? 'email')
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('templeNotificationTemplate.slug')}
                            placeholder={t('templeNotificationTemplate.slugPlaceholder')}
                            description={t('input.helptexts.slug')}
                            value={value.slug}
                            error={errors.slug}
                            onChange={(event) =>
                                onChange('slug', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('templeNotificationTemplate.description')}
                            placeholder={t('templeNotificationTemplate.descriptionPlaceholder')}
                            value={value.description}
                            error={errors.description}
                            onChange={(event) =>
                                onChange('description', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('templeNotificationTemplate.active')}
                            checked={value.is_active}
                            onChange={(event) =>
                                onChange('is_active', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
