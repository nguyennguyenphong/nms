import { TagsInput } from '@mantine/core';

import type {
    TempleNotificationTemplateFormChange,
    TempleNotificationTemplateFormData,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TemplateVariablesSectionProps {
    value: TempleNotificationTemplateFormData;
    errors: Partial<Record<string, string>>;
    onChange: TempleNotificationTemplateFormChange;
}

export default function TemplateVariablesSection({
    value,
    errors,
    onChange,
}: TemplateVariablesSectionProps) {
    const { t } = useTranslation();

    const variableError =
        errors.variables ??
        Object.entries(errors).find(([key]) => key.startsWith('variables.'))?.[1];

    return (
        <SectionCard
            title={t('cards.templateVariables')}
            description={t('cards.templateVariablesDescription')}
        >
            <TagsInput
                label={t('templeNotificationTemplate.variables')}
                placeholder={t('templeNotificationTemplate.variablesPlaceholder')}
                description={t('templeNotificationTemplate.variablesHelper')}
                value={value.variables}
                error={variableError}
                onChange={(nextVariables) => onChange('variables', nextVariables)}
                splitChars={[',', ' ']}
                clearable
            />
        </SectionCard>
    );
}
