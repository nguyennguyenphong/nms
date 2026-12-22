import type {
    PeriodSelectOption,
    SelectOption,
    TempleRefugeRegistrationItem,
} from '@/features/admin/temple-refuge-registrations/types';

export interface TempleRefugeRegistrationFormValues {
    slug: string;
    period_id: string;
    buddhist_id: string;
    full_name: string;
    gender: string;
    date_of_birth: string;
    phone: string;
    email: string;
    address: string;
    desired_dharma_name: string;
    assigned_dharma_name: string;
    refuge_master: string;
    certificate_number: string;
    ceremony_date: string;
    status: string;
    note: string;
}

export interface TempleRefugeRegistrationFormProps {
    item?: TempleRefugeRegistrationItem;
    buddhistOptions: SelectOption[];
    periodOptions: PeriodSelectOption[];
    genderOptions: SelectOption[];
    statusOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
