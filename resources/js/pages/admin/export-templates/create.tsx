import { lazy } from 'react';

import type { ExportTemplateCreateProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const ExportTemplateForm = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/ExportTemplateForm'
        ),
);

export default function ExportTemplateCreate({
    typeOptions,
    orientationOptions,
    paperSizeOptions,
    modelOptions,
    urls,
}: ExportTemplateCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.exportTemplatesCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.exportTemplatesCreateTitle')}
                    description={t(
                        'pageHeader.exportTemplatesCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.exportTemplates'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <ExportTemplateForm
                        typeOptions={typeOptions}
                        orientationOptions={orientationOptions}
                        paperSizeOptions={paperSizeOptions}
                        modelOptions={modelOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
