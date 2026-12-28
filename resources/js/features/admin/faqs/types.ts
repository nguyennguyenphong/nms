import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface FaqItem extends BaseResourceRecord {
    answer: string | number | boolean | null;
    asker_name?: string | null;
    asker_email?: string | null;
    category: string | number | boolean | null;
    display_order: number | null;
    is_featured: boolean;
    show_on_website: boolean;
    send_email_on_answer: boolean;
    is_active: boolean;
    answered_at?: string | null;
    email_sent_at?: string | null;
    answered_by_name?: string | null;
    question: string | number | boolean | null;
    slug: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface FaqIndexProps {
    items: ResourcePaginatedData<FaqItem>;
    filters: BaseResourceFilters;
    stats?: {
        total: number;
        active: number;
        inactive: number;
        deleted: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface FaqCreateProps {
    categoryOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface FaqShowProps {
    item: FaqItem;
    categoryOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface FaqDeleteProps {
    item: FaqItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
