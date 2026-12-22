import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, TextareaField } from '@/shared/ui';

interface TemplateCodeSectionProps {
    data: ExportTemplateFormValues;
    errors: Partial<Record<keyof ExportTemplateFormValues, string>>;
    onChange: <K extends keyof ExportTemplateFormValues>(
        key: K,
        value: ExportTemplateFormValues[K],
    ) => void;
}

export default function TemplateCodeSection({
    data,
    errors,
    onChange,
}: TemplateCodeSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('exportTemplates.codeSectionTitle')}
            description={t('exportTemplates.codeSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={12}>
                    <TextareaField
                        required
                        label={t('exportTemplates.htmlContent')}
                        placeholder={t('exportTemplates.htmlContentPlaceholder')}
                        description={t('exportTemplates.htmlContentHelpText')}
                        value={data.html_content}
                        error={errors.html_content}
                        rows={12}
                        styles={{
                            input: {
                                fontFamily: 'monospace',
                                fontSize: '0.85rem',
                            },
                        }}
                        onChange={(event) =>
                            onChange('html_content', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextareaField
                        label={t('exportTemplates.cssContent')}
                        placeholder={t('exportTemplates.cssContentPlaceholder')}
                        description={t('exportTemplates.cssContentHelpText')}
                        value={data.css_content}
                        error={errors.css_content}
                        rows={6}
                        styles={{
                            input: {
                                fontFamily: 'monospace',
                                fontSize: '0.85rem',
                            },
                        }}
                        onChange={(event) =>
                            onChange('css_content', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextareaField
                        label={t('exportTemplates.variables')}
                        placeholder={t('exportTemplates.variablesPlaceholder')}
                        description={t('exportTemplates.variablesHelpText')}
                        value={data.variables}
                        error={errors.variables}
                        rows={6}
                        styles={{
                            input: {
                                fontFamily: 'monospace',
                                fontSize: '0.85rem',
                            },
                        }}
                        onChange={(event) =>
                            onChange('variables', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
