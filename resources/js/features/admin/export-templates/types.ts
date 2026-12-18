import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface ExportTemplateItem extends BaseResourceRecord {
    css_content: string | number | boolean | null;
    description: string | number | boolean | null;
    html_content: string | number | boolean | null;
    is_active: boolean;
    name: string | number | boolean | null;
    orientation: string | number | boolean | null;
    paper_size: string | number | boolean | null;
    slug: string | number | boolean | null;
    type: string | number | boolean | null;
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
