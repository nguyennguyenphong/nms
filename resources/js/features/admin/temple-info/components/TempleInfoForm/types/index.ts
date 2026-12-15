import type { TempleInfoItem } from '@/features/admin/temple-info/types';

export interface TempleInfoFormData {
    name: string;
    address: string;
    founding_year: string;
    slogan: string;
    open_hours: string;
    close_hours: string;
    description: string;
    history: string;
    phone: string;
    email: string;
    contact_person: string;
    facebook_url: string;
    youtube_url: string;
    tiktok_url: string;
    zalo_url: string;
    logo: File | string | null;
    logo_removed: boolean;
    map_embedded: string;
    map_latitude: number | '';
    map_longitude: number | '';
    future_direction_title: string;
    orientation_slogan: string;
    orientation_content: string;
    bank_account_name: string;
    bank_account_number: string;
    bank_name: string;
    tax_code: string;
    version: number;
}

export type TempleInfoFormChange = <K extends keyof TempleInfoFormData>(
    field: K,
    value: TempleInfoFormData[K],
) => void;

export interface TempleInfoFormProps {
    item: TempleInfoItem | null;
    actionUrl: string;
}
