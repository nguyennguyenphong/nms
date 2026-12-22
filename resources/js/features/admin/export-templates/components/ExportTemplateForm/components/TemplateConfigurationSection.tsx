import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import type { SelectOption } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField, SwitchField } from '@/shared/ui';

interface TemplateConfigurationSectionProps {
    data: ExportTemplateFormValues;
    errors: Partial<Record<keyof ExportTemplateFormValues, string>>;
    orientationOptions: SelectOption[];
    paperSizeOptions: SelectOption[];
    onChange: <K extends keyof ExportTemplateFormValues>(
        key: K,
        value: ExportTemplateFormValues[K],
    ) => void;
}

export default function TemplateConfigurationSection({
    data,
    errors,
    orientationOptions,
    paperSizeOptions,
    onChange,
}: TemplateConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('exportTemplates.configurationSectionTitle')}
            description={t('exportTemplates.configurationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('exportTemplates.orientation')}
                        placeholder={t('exportTemplates.orientationPlaceholder')}
                        description={t('exportTemplates.orientationHelpText')}
                        data={orientationOptions}
                        value={data.orientation || null}
                        error={errors.orientation}
                        onChange={(value) =>
                            onChange('orientation', value ?? 'portrait')
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('exportTemplates.paperSize')}
                        placeholder={t('exportTemplates.paperSizePlaceholder')}
                        description={t('exportTemplates.paperSizeHelpText')}
                        data={paperSizeOptions}
                        value={data.paper_size || null}
                        error={errors.paper_size}
                        onChange={(value) =>
                            onChange('paper_size', value ?? 'A4')
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('exportTemplates.isActive')}
                        description={t('exportTemplates.isActiveHelpText')}
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
