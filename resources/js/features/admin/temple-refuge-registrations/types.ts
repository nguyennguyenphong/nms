import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleRefugeRegistrationItem extends BaseResourceRecord {
    address: string | number | boolean | null;
    assigned_dharma_name: string | number | boolean | null;
    buddhist_id: string | number | boolean | null;
    ceremony_date: string | number | boolean | null;
    certificate_number: string | number | boolean | null;
    date_of_birth: string | number | boolean | null;
    desired_dharma_name: string | number | boolean | null;
    email: string | number | boolean | null;
    full_name: string | number | boolean | null;
    gender: string | number | boolean | null;
    note: string | number | boolean | null;
    phone: string | number | boolean | null;
    refuge_master: string | number | boolean | null;
    slug: string | number | boolean | null;
    status: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleRefugeRegistrationIndexProps {
    items: ResourcePaginatedData<TempleRefugeRegistrationItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        completed: number;
        pending: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleRefugeRegistrationCreateProps {
    buddhistOptions: SelectOption[];
    genderOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleRefugeRegistrationShowProps {
    item: TempleRefugeRegistrationItem;
    buddhistOptions: SelectOption[];
    genderOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleRefugeRegistrationDeleteProps {
    item: TempleRefugeRegistrationItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
