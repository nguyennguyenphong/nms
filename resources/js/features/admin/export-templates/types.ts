import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface ExportTemplateVariableItem {
    name: string;
    type?: string;
    label?: string;
}

export interface ExportTemplateItem extends BaseResourceRecord {
    model_id: string | null;
    model_type: string | null;
    name: string;
    slug: string;
    type: string;
    description: string | null;
    html_content: string;
    css_content: string | null;
    variables: ExportTemplateVariableItem[];
    orientation: string;
    paper_size: string;
    is_active: boolean;
    created_at: string | null;
    updated_at: string | null;
    created_by_name?: string | null;
    updated_by_name?: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface ExportTemplateIndexProps {
    items: ResourcePaginatedData<ExportTemplateItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        active: number;
        inactive: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface ExportTemplateCreateProps {
    typeOptions: SelectOption[];
    orientationOptions: SelectOption[];
    paperSizeOptions: SelectOption[];
    modelOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface ExportTemplateShowProps {
    item: ExportTemplateItem;
    typeOptions: SelectOption[];
    orientationOptions: SelectOption[];
    paperSizeOptions: SelectOption[];
    modelOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface ExportTemplateDeleteProps {
    item: ExportTemplateItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
