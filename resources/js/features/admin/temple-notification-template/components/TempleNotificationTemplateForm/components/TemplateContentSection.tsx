import { Stack } from '@mantine/core';

import type {
    TempleNotificationTemplateFormChange,
    TempleNotificationTemplateFormData,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TemplateContentSectionProps {
    value: TempleNotificationTemplateFormData;
    errors: Partial<Record<keyof TempleNotificationTemplateFormData, string>>;
    onChange: TempleNotificationTemplateFormChange;
}

export default function TemplateContentSection({
    value,
    errors,
    onChange,
}: TemplateContentSectionProps) {
    const { t } = useTranslation();

    const isDevelopingChannel = value.channel === 'sms' || value.channel === 'in_app';

    return (
        <SectionCard
            title={t('cards.templateContent')}
            description={t('cards.templateContentDescription')}
        >
            <Stack gap="md">
                {isDevelopingChannel && (
                    <FeedbackAlert
                        color="yellow"
                        icon={<Icon name="alertTriangle" size={18} />}
                    >
                        {t('templeNotificationTemplate.featureInDevelopment')}
                    </FeedbackAlert>
                )}

                {value.channel === 'email' && (
                    <>
                        <TextField
                            required
                            label={t('templeNotificationTemplate.subject')}
                            placeholder={t('templeNotificationTemplate.subjectPlaceholder')}
                            value={value.subject}
                            error={errors.subject}
                            onChange={(event) =>
                                onChange('subject', event.currentTarget.value)
                            }
                        />
                        <TinyMCEEditor
                            required
                            label={t('templeNotificationTemplate.emailContent')}
                            value={value.email_content}
                            onChange={(nextValue) => onChange('email_content', nextValue)}
                            error={errors.email_content}
                            toolbar="full"
                            minHeight={360}
                            uploadContext="temple-notification-templates"
                        />
                    </>
                )}

                {value.channel === 'sms' && (
                    <TextareaField
                        disabled
                        label={t('templeNotificationTemplate.smsContent')}
                        placeholder={t('templeNotificationTemplate.smsContentPlaceholder')}
                        value={value.sms_content}
                        error={errors.sms_content}
                        rows={5}
                        onChange={(event) =>
                            onChange('sms_content', event.currentTarget.value)
                        }
                    />
                )}

                {value.channel === 'push' && (
                    <TextareaField
                        required
                        label={t('templeNotificationTemplate.pushContent')}
                        placeholder={t('templeNotificationTemplate.pushContentPlaceholder')}
                        value={value.push_content}
                        error={errors.push_content}
                        rows={5}
                        onChange={(event) =>
                            onChange('push_content', event.currentTarget.value)
                        }
                    />
                )}

                {value.channel === 'in_app' && (
                    <TextareaField
                        disabled
                        label={t('templeNotificationTemplate.inAppContent')}
                        placeholder={t('templeNotificationTemplate.inAppContentPlaceholder')}
                        value={value.in_app_content}
                        error={errors.in_app_content}
                        rows={5}
                        onChange={(event) =>
                            onChange('in_app_content', event.currentTarget.value)
                        }
                    />
                )}
            </Stack>
        </SectionCard>
    );
}
