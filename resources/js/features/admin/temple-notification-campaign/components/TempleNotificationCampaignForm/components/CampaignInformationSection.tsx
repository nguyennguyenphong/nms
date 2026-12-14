import { Grid, Stack } from '@mantine/core';

import type {
    TempleNotificationCampaignFormChange,
    TempleNotificationCampaignFormData,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface CampaignInformationSectionProps {
    value: TempleNotificationCampaignFormData;
    errors: Partial<Record<keyof TempleNotificationCampaignFormData, string>>;
    categories: TempleNotificationCampaignFormProps['categories'];
    templates: TempleNotificationCampaignFormProps['templates'];
    channels: TempleNotificationCampaignFormProps['channels'];
    onChange: TempleNotificationCampaignFormChange;
}

export default function CampaignInformationSection({
    value,
    errors,
    categories,
    templates,
    channels,
    onChange,
}: CampaignInformationSectionProps) {
    const { t } = useTranslation();

    function handleTemplateChange(nextTemplateId: string | null) {
        const templateId = nextTemplateId ?? '';
        onChange('template_id', templateId);

        const matchedTemplate = templates.find(
            (template) => String(template.id) === templateId,
        );
        onChange('channel', matchedTemplate?.channel ?? '');
    }

    return (
        <SectionCard
            title={t('cards.campaignInformation')}
            description={t('cards.campaignInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            autoFocus
                            label={t('templeNotificationCampaign.category')}
                            placeholder={t('templeNotificationCampaign.categoryPlaceholder')}
                            data={categories.map((category) => ({
                                value: String(category.id),
                                label: category.notification_category_name,
                                disabled: !category.is_active,
                            }))}
                            value={value.notification_category_id || null}
                            error={errors.notification_category_id}
                            onChange={(nextValue) =>
                                onChange('notification_category_id', nextValue ?? '')
                            }
                            searchable
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            label={t('templeNotificationCampaign.template')}
                            placeholder={t('templeNotificationCampaign.templatePlaceholder')}
                            data={templates.map((template) => ({
                                value: String(template.id),
                                label: template.name,
                                disabled: !template.is_active,
                            }))}
                            value={value.template_id || null}
                            error={errors.template_id}
                            onChange={handleTemplateChange}
                            searchable
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            label={t('templeNotificationCampaign.title')}
                            placeholder={t('templeNotificationCampaign.titlePlaceholder')}
                            value={value.title}
                            error={errors.title}
                            onChange={(event) =>
                                onChange('title', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            disabled
                            label={t('templeNotificationCampaign.channel')}
                            data={channels}
                            value={value.channel || null}
                            error={errors.channel}
                            onChange={() => undefined}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('templeNotificationCampaign.slug')}
                            placeholder={t('templeNotificationCampaign.slugPlaceholder')}
                            description={t('input.helptexts.slug')}
                            value={value.slug}
                            error={errors.slug}
                            onChange={(event) =>
                                onChange('slug', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('templeNotificationCampaign.description')}
                            placeholder={t('input.placeholders.description')}
                            value={value.description}
                            onChange={(nextValue) => onChange('description', nextValue)}
                            error={errors.description}
                            toolbar="full"
                            minHeight={360}
                            required
                            uploadContext="temple-notification-campaigns"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
