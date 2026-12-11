export type TempleNewsSortBy =
    | 'title'
    | 'slug'
    | 'status'
    | 'priority_level'
    | 'view_count'
    | 'published_at'
    | 'created_at'
    | 'updated_at';

export type TempleNewsSortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleNewsContentSetting {
    sort_order?: number;
    notification_method?: string;
    is_public?: boolean;
    is_featured?: boolean;
    is_breaking?: boolean;
    is_repeated?: boolean;
    allow_comment?: boolean;
    allow_share?: boolean;
    allow_download?: boolean;
    allow_print?: boolean;
    meta_title?: string | null;
    meta_slug?: string | null;
    meta_description?: string | null;
    meta_keywords?: string | null;
    canonical_url?: string | null;
}

export interface TempleNews {
    id: number;
    category_id: number;
    category_name: string | null;
    category_url: string | null;
    title: string;
    slug: string;
    summary: string;
    content: string;
    video_url: string | null;
    author_id: number | null;
    author_name: string | null;
    priority_level: number;
    priority_label: string;
    priority_badge: string;
    view_count: number;
    share_count: number;
    comment_count: number;
    like_count: number;
    status: string;
    status_label: string;
    status_badge: string;
    published_at: string | null;
    published_at_raw: string | null;
    thumbnail: string | null;
    banner: string | null;
    content_setting: TempleNewsContentSetting | null;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface TempleNewsCategoryOption {
    id: number;
    news_category_name: string;
    is_active: boolean;
}

export interface TempleNewsFilters {
    search: string | null;
    categoryId: number | null;
    status: string | null;
    priorityLevel: number | null;
    sortBy: TempleNewsSortBy;
    sortDir: TempleNewsSortDirection;
    perPage: number;
    page: number;
}

export interface TempleNewsUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    deleteConfirmation?: string;
    delete?: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}
