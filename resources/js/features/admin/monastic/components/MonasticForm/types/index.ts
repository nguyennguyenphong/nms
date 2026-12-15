import type { MonasticItem, SelectOption } from '@/features/admin/monastic/types';

export interface MonasticFormData {
    user_id: string;
    dharma_name: string;
    full_name: string;
    han_nom_name: string;
    lineage_sect: string;
    teacher_name: string;
    gender: string;
    role_at_temple: string;
    rank_title: string;
    education_level: string;
    ordination_date: string;
    precept_date: string;
    display_order: number | '';
    is_current: boolean;
    is_published: boolean;
    is_deceased: boolean;
    date_of_death: string;
    avatar: File | string | null;
    remove_avatar: boolean;
    biography: string;
    version: number;
}

export type MonasticFormChange = <K extends keyof MonasticFormData>(
    field: K,
    value: MonasticFormData[K],
) => void;

export interface MonasticFormProps {
    item: MonasticItem | null;
    users: SelectOption[];
    genders: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
    searchUsersUrl?: string;
}
