export type DharmaVoiceSortBy =
    | 'title'
    | 'slug'
    | 'type'
    | 'status'
    | 'viewCount'
    | 'isFeatured'
    | 'createdAt'
    | 'updatedAt';

export type DharmaVoiceColumnAccessor =
    | 'title'
    | 'slug'
    | 'type'
    | 'status'
    | 'view_count'
    | 'is_featured'
    | 'created_at'
    | 'updated_at';

export type DharmaVoiceSortDirection = 'asc' | 'desc';

export interface DharmaVoiceFilters {
    search: string | null;
    categoryId: string | null;
    type: string | null;
    status: string | null;
    sortBy: DharmaVoiceSortBy;
    sortDir: DharmaVoiceSortDirection;
    perPage: number;
    page: number;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface DharmaVoiceCategoryOption {
    id: number;
    dharma_category_name: string;
    is_active: boolean;
}

export interface DharmaVoice {
    id: number;
    category_id: number;
    monastic_id: number | null;
    monastic_name: string | null;
    title: string;
    slug: string | null;
    description: string | null;
    content: string | null;
    type: 'video' | 'audio' | 'text' | string;
    type_label: string;
    media_url: string | null;
    duration: number | null;
    duration_formatted: string;
    view_count: number;
    is_featured: boolean;
    status: 'draft' | 'published' | 'archived' | string;
    status_label: string;
    status_badge: string;
    thumbnail: string | null;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
    category_name: string | null;
}

export interface PaginatedData<T> {
    current_page: number;
    data: T[];
    from: number | null;
    last_page: number;
    per_page: number;
    to: number | null;
    total: number;
}

export interface DharmaVoiceUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}
