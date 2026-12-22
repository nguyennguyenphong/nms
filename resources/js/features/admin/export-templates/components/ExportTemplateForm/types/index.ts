import type {
    ExportTemplateItem,
    SelectOption,
} from '@/features/admin/export-templates/types';

export interface ExportTemplateFormValues {
    model_id: string;
    model_type: string;
    name: string;
    slug: string;
    type: string;
    description: string;
    html_content: string;
    css_content: string;
    variables: string;
    orientation: string;
    paper_size: string;
    is_active: boolean;
}

export interface ExportTemplateFormProps {
    item?: ExportTemplateItem;
    typeOptions: SelectOption[];
    orientationOptions: SelectOption[];
    paperSizeOptions: SelectOption[];
    modelOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
