export type NewsCategorySortBy =
    | 'newsCategoryName'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type NewsCategoryColumnAccessor =
    | 'news_category_name'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type NewsCategorySortDirection = 'asc' | 'desc';

export interface NewsCategoryFilters {
    search: string | null;
    sortBy: NewsCategorySortBy;
    sortDir: NewsCategorySortDirection;
    perPage: number;
    page: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel::toArray()
 */
export interface NewsCategory {
    id: number;
    slug: string | null;
    news_category_name: string;
    description: string | null;
    is_active: boolean;
    display_order: number;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface RelatedNewsSummary {
    id: number;
    title: string;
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

export interface NewsCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: NewsCategory;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

/**
 * Matches App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory\TempleNewsCategoryRequest
 */
export interface CategoryFormData {
    news_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
