import { lazy } from 'react';

import type { ExportTemplateShowProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const ExportTemplateForm = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/ExportTemplateForm'
        ),
);

export default function ShowPage({
    item,
    typeOptions,
    orientationOptions,
    paperSizeOptions,
    modelOptions,
    urls,
}: ExportTemplateShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.exportTemplatesDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={
                        item.name || t('pageHeader.exportTemplatesDetailTitle')
                    }
                    description={t(
                        'pageHeader.exportTemplatesDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.exportTemplates'),
                            href: urls.index,
                        },
                        { label: item.name || `#${item.id}` },
                    ]}
                />

                <LazySection height={360}>
                    <ExportTemplateForm
                        item={item}
                        typeOptions={typeOptions}
                        orientationOptions={orientationOptions}
                        paperSizeOptions={paperSizeOptions}
                        modelOptions={modelOptions}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
