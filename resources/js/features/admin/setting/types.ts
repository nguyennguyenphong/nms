export type SortDirection = 'asc' | 'desc';

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface SettingItem {
    id: number;
    key_name: string;
    group_name: string;
    type: string;
    options?: SelectOption[];
    value: string;
    display_value: string;
    has_secret: boolean;
    description: string | null;
    is_encrypted: boolean;
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation: string;
    };
}

export interface SettingFilters {
    search?: string | null;
    groupName?: string | null;
    type?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface SettingIndexPageProps {
    settings: PaginatedData<SettingItem>;
    filters: SettingFilters;
    totalSettings: number;
    encryptedSettings: number;
    plainSettings: number;
    groupCount: number;
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    perPageOptions: number[];
    urls: {
        index: string;
        create: string;
    };
}
