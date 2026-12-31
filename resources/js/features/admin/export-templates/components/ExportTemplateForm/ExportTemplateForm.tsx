import {
    TemplateCodeSection,
    TemplateConfigurationSection,
    TemplateInformationSection,
} from '@/features/admin/export-templates/components/ExportTemplateForm/components';
import { useExportTemplateForm } from '@/features/admin/export-templates/components/ExportTemplateForm/hooks/useExportTemplateForm';
import type { ExportTemplateFormProps } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack, LazySection } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function ExportTemplateForm({
    item,
    typeOptions,
    orientationOptions,
    paperSizeOptions,
    modelOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: ExportTemplateFormProps) {
    const { t } = useTranslation();
    const { data, setField, errors, processing, handleSubmit } =
        useExportTemplateForm({
            item,
            actionUrl,
            method,
        });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md">
                <LazySection height={220}>
                    <TemplateInformationSection
                        data={data}
                        errors={errors}
                        typeOptions={typeOptions}
                        modelOptions={modelOptions}
                        onChange={setField}
                    />
                </LazySection>

                <LazySection height={340}>
                    <TemplateCodeSection
                        data={data}
                        errors={errors}
                        onChange={setField}
                    />
                </LazySection>

                <LazySection height={160}>
                    <TemplateConfigurationSection
                        data={data}
                        errors={errors}
                        orientationOptions={orientationOptions}
                        paperSizeOptions={paperSizeOptions}
                        onChange={setField}
                    />
                </LazySection>

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                  show: true,
                                  href: deleteConfirmationUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
