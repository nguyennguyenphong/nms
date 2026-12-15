import type { SelectOption, TempleAbbotItem } from '@/features/admin/temple-abbot/types';

export interface AbbotFormData {
    dharma_name: string;
    full_name: string;
    han_nom_name: string;
    monastic_id: string;
    home_town: string;
    education: string;
    date_of_birth: string;
    ordination_year: string;
    date_of_death: string;
    tenure: string;
    tenure_start_year: string;
    tenure_end_year: string;
    lineage_sect: string;
    teacher_name: string;
    avatar: File | string | null;
    remove_avatar: boolean;
    achievements: string;
    note: string;
    display_order: number | '';
    is_current: boolean;
    is_published: boolean;
    status: boolean;
    version: number;
}

export type AbbotFormChange = <K extends keyof AbbotFormData>(
    field: K,
    value: AbbotFormData[K],
) => void;

export interface AbbotFormProps {
    item: TempleAbbotItem | null;
    monastics: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
    exportPdfUrl?: string;
    searchMonasticsUrl?: string;
}
