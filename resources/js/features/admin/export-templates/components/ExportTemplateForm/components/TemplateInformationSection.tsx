import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import type { SelectOption } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';

interface TemplateInformationSectionProps {
    data: ExportTemplateFormValues;
    errors: Partial<Record<keyof ExportTemplateFormValues, string>>;
    typeOptions: SelectOption[];
    modelOptions: SelectOption[];
    onChange: <K extends keyof ExportTemplateFormValues>(
        key: K,
        value: ExportTemplateFormValues[K],
    ) => void;
}

export default function TemplateInformationSection({
    data,
    errors,
    typeOptions,
    modelOptions,
    onChange,
}: TemplateInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('exportTemplates.informationSectionTitle')}
            description={t('exportTemplates.informationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('exportTemplates.name')}
                        placeholder={t('exportTemplates.namePlaceholder')}
                        description={t('exportTemplates.nameHelpText')}
                        value={data.name}
                        error={errors.name}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('name', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('exportTemplates.slug')}
                        placeholder={t('exportTemplates.slugPlaceholder')}
                        description={t('exportTemplates.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('exportTemplates.type')}
                        placeholder={t('exportTemplates.typePlaceholder')}
                        description={t('exportTemplates.typeHelpText')}
                        data={typeOptions}
                        value={data.type || null}
                        error={errors.type}
                        onChange={(value) => onChange('type', value ?? 'other')}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        searchable
                        clearable
                        label={t('exportTemplates.model')}
                        placeholder={t('exportTemplates.modelPlaceholder')}
                        description={t('exportTemplates.modelHelpText')}
                        data={modelOptions}
                        value={data.model_id || null}
                        error={errors.model_id}
                        onChange={(value) => onChange('model_id', value ?? '')}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={12}>
                    <TextareaField
                        label={t('exportTemplates.description')}
                        placeholder={t('exportTemplates.descriptionPlaceholder')}
                        description={t('exportTemplates.descriptionHelpText')}
                        value={data.description}
                        error={errors.description}
                        rows={2}
                        maxLength={1000}
                        onChange={(event) =>
                            onChange('description', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
