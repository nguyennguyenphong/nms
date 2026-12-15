import type {
    BuddhistItem,
    BuddhistPdfAssets,
    BuddhistTempleInfo,
    SelectOption,
} from '@/features/admin/buddhist/types';

export interface BuddhistFormData {
    user_id: string;
    dharma_name: string;
    full_name: string;
    date_of_birth: string;
    gender: string;
    address: string;
    city: string;
    ward: string;
    has_taken_refuge: boolean;
    refuge_date: string;
    refuge_master: string;
    refuge_certificate_number: string;
    occupation: string;
    education_level: string;
    volunteer_skills: string[];
    url_qualification: string;
    member_status: boolean;
}

export type BuddhistFormChange = <K extends keyof BuddhistFormData>(
    field: K,
    value: BuddhistFormData[K],
) => void;

export interface BuddhistFormProps {
    item?: BuddhistItem | null;
    templeInfo?: BuddhistTempleInfo | null;
    pdfAssets?: BuddhistPdfAssets;
    users: SelectOption[];
    genders: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    exportRefugeCardUrl?: string;
    deleteConfirmationUrl?: string;
    searchUsersUrl?: string;
}
