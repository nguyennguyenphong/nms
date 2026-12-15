export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface MonasticItem {
    id: number;
    version: number;
    user_id: number | null;
    dharma_name: string;
    full_name: string | null;
    han_nom_name: string | null;
    lineage_sect: string | null;
    teacher_name: string | null;
    gender: 'male' | 'female';
    gender_label: string;
    role_at_temple: string | null;
    rank_title: string | null;
    avatar: string | null;
    display_order: number;
    is_current: boolean;
    is_published: boolean;
    is_deceased: boolean;
    date_of_death: number | null;
    ordination_date: string | null;
    precept_date: string | null;
    education_level: string | null;
    biography: string | null;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export interface SelectOption {
    value: string;
    label: string;
    disabled?: boolean;
}

export interface MonasticFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: 'asc' | 'desc';
    perPage?: number;
    page?: number;
}

export interface MonasticUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    deleteConfirmation?: string;
    delete?: string;
    searchUsers?: string;
}

export interface MonasticIndexPageProps {
    monastics: PaginatedData<MonasticItem>;
    totalRecords: number;
    totalCurrent: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: MonasticFilters;
    urls: MonasticUrls;
}
