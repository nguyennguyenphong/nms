import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface PeriodSelectOption extends SelectOption {
    ceremony_date: string;
    refuge_master?: string;
}

export interface TempleRefugePeriodItem {
    id: number;
    title: string;
    slug: string;
    ceremony_date: string | null;
    ceremony_date_formatted?: string | null;
    registration_start_at: string | null;
    registration_end_at: string | null;
    max_participants: number | null;
    registered_count: number;
    remaining_slots: number | null;
    refuge_master: string | null;
    location: string | null;
    description: string | null;
    is_open: boolean;
    is_active: boolean;
}

export interface TempleRefugeRegistrationItem extends BaseResourceRecord {
    slug: string | null;
    period_id: string | null;
    period_title?: string | null;
    buddhist_id: string | null;
    buddhist_name?: string | null;
    full_name: string;
    gender: string;
    date_of_birth: string | null;
    date_of_birth_formatted?: string | null;
    phone: string;
    email: string | null;
    address: string;
    desired_dharma_name: string | null;
    assigned_dharma_name: string | null;
    refuge_master: string | null;
    certificate_number: string | null;
    ceremony_date: string | null;
    ceremony_date_formatted?: string | null;
    status: string;
    note: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by_name?: string | null;
    updated_by_name?: string | null;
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
    activePeriod: TempleRefugePeriodItem | null;
    publicRegisterUrl: string;
    urls: {
        index: string;
        create?: string | null;
        savePeriod: string;
        periodIndex: string;
        periodCreate: string;
        periodShow?: string | null;
    };
}

export interface TempleRefugeRegistrationCreateProps {
    buddhistOptions: SelectOption[];
    periodOptions: PeriodSelectOption[];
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
    periodOptions: PeriodSelectOption[];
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
