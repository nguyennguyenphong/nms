export interface BuddhistItem {
    id: number;
    user_id: number | null;
    dharma_name: string | null;
    full_name: string;
    date_of_birth: string | null;
    gender: string | null;
    address: string | null;
    city: string | null;
    ward: string | null;
    has_taken_refuge: boolean;
    refuge_date: string | null;
    refuge_master: string | null;
    refuge_certificate_number: string | null;
    occupation: string | null;
    education_level: string | null;
    volunteer_skills: string[] | null;
    url_qualification: string | null;
    member_status: boolean;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string;
    export_refuge_card_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export type BuddhistSortBy =
    | 'fullName'
    | 'dharmaName'
    | 'dateOfBirth'
    | 'refugeDate'
    | 'memberStatus'
    | 'createdAt'
    | 'updatedAt';

export type BuddhistSortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
    disabled?: boolean;
}

export interface BuddhistFilters {
    search?: string | null;
    sortBy?: BuddhistSortBy;
    sortDir?: BuddhistSortDirection;
    perPage?: number;
    page?: number;
}

export interface BuddhistUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    exportRefugeCard?: string;
    deleteConfirmation?: string;
    delete?: string;
    searchUsers?: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
}

export interface BuddhistTempleInfo {
    name: string;
    address: string;
    phone: string;
    contact_person: string;
    logo: string;
}

export interface BuddhistPdfAssets {
    quanAmImageUrl: string | null;
    templeLogoUrl: string | null;
    refugeCardBgUrl: string | null;
}

export interface BuddhistIndexPageProps {
    buddhists: PaginatedData<BuddhistItem>;
    totalRecords: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: BuddhistFilters;
    urls: BuddhistUrls;
}
