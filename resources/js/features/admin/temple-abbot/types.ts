export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface TempleAbbotItem {
    id: number;
    dharma_name: string;
    han_nom_name: string | null;
    full_name: string;
    date_of_birth: number | null;
    date_of_death: number | null;
    ordination_year: number | null;
    tenure: string;
    tenure_start_year: number | null;
    tenure_end_year: number | null;
    is_current: boolean;
    achievements: string | null;
    note: string | null;
    education: string | null;
    lineage_sect: string | null;
    teacher_name: string | null;
    monastic_id: number | null;
    home_town: string | null;
    is_published: boolean;
    status: boolean;
    avatar_abbot: string | null;
    avatar: string | null;
    display_order: number;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
    version: number;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export type TempleAbbotSortBy =
    | 'dharmaName'
    | 'fullName'
    | 'dateOfBirth'
    | 'tenure'
    | 'tenureStartYear'
    | 'isCurrent'
    | 'isPublished'
    | 'displayOrder'
    | 'createdAt'
    | 'updatedAt';

export type TempleAbbotSortDirection = 'asc' | 'desc';

export interface MonasticPrefill {
    dharma_name: string;
    full_name: string;
    han_nom_name: string;
    lineage_sect: string;
    teacher_name: string;
    education: string;
    ordination_year: number | null;
    date_of_death: number | null;
    note: string;
    avatar: string | null;
}

export interface SelectOption {
    value: string;
    label: string;
    prefill?: MonasticPrefill;
}

export interface TempleAbbotFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: 'asc' | 'desc';
    perPage?: number;
    page?: number;
}

export interface TempleAbbotUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    deleteConfirmation?: string;
    delete?: string;
    searchMonastics?: string;
}

export interface TempleAbbotIndexPageProps {
    abbots: PaginatedData<TempleAbbotItem>;
    totalRecords: number;
    totalCurrent: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: TempleAbbotFilters;
    urls: TempleAbbotUrls;
}
