import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import type { ExportTemplateItem } from '@/features/admin/export-templates/types';

export function getExportTemplateFormData(
    item?: ExportTemplateItem,
): ExportTemplateFormValues {
    const rawVariables = item?.variables;
    const variablesString = Array.isArray(rawVariables)
        ? JSON.stringify(rawVariables, null, 2)
        : '[]';

    return {
        model_id: item?.model_id ?? '',
        model_type: item?.model_type ?? '',
        name: item?.name ?? '',
        slug: item?.slug ?? '',
        type: item?.type ?? 'email',
        description: item?.description ?? '',
        html_content: item?.html_content ?? '',
        css_content: item?.css_content ?? '',
        variables: variablesString,
        orientation: item?.orientation ?? 'portrait',
        paper_size: item?.paper_size ?? 'A4',
        is_active: item ? Boolean(item.is_active) : true,
    };
}
