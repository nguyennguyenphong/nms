import { lazy, Suspense, useState } from 'react';

import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppButton,
    AppGrid,
    AppGroup,
    JsonField,
    SectionCard,
    TextareaField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const TemplatePreviewModal = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/components/TemplatePreviewModal'
        ),
);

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
    const [hasOpenedPreview, setHasOpenedPreview] = useState(false);
    const [previewOpened, setPreviewOpened] = useState(false);

    const handleOpenPreview = () => {
        if (!hasOpenedPreview) {
            setHasOpenedPreview(true);
            requestAnimationFrame(() => setPreviewOpened(true));
            return;
        }
        setPreviewOpened(true);
    };

    return (
        <SectionCard
            title={t('exportTemplates.codeSectionTitle')}
            description={t('exportTemplates.codeSectionDescription')}
            actions={
                <AppGroup gap="xs">
                    <AppButton
                        type="button"
                        variant="light"
                        leftSection={<Icon name="eye" size={16} />}
                        disabled={!data.html_content.trim()}
                        onClick={handleOpenPreview}
                    >
                        {t('exportTemplates.preview')}
                    </AppButton>
                </AppGroup>
            }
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

                <AppGrid.Col span={12}>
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

                <AppGrid.Col span={12}>
                    <JsonField
                        label={t('exportTemplates.variables')}
                        placeholder={t('exportTemplates.variablesPlaceholder')}
                        description={t('exportTemplates.variablesHelpText')}
                        validationError={t('exportTemplates.invalidJson')}
                        value={data.variables}
                        error={errors.variables}
                        onChange={(value) => onChange('variables', value)}
                    />
                </AppGrid.Col>
            </AppGrid>

            {hasOpenedPreview && (
                <Suspense fallback={null}>
                    <TemplatePreviewModal
                        opened={previewOpened}
                        onClose={() => setPreviewOpened(false)}
                        htmlContent={data.html_content}
                        cssContent={data.css_content}
                        variablesJson={data.variables}
                        title={
                            data.name
                                ? `${t('exportTemplates.previewTitle')}: ${data.name}`
                                : t('exportTemplates.previewTitle')
                        }
                    />
                </Suspense>
            )}
        </SectionCard>
    );
}
