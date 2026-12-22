import { lazy } from 'react';

export const TemplateInformationSection = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/components/TemplateInformationSection'
        ),
);

export const TemplateCodeSection = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/components/TemplateCodeSection'
        ),
);

export const TemplateConfigurationSection = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateForm/components/TemplateConfigurationSection'
        ),
);
