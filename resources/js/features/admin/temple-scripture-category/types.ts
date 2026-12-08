export type ScriptureCategorySortBy =
    | 'scriptureCategoryName'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type ScriptureCategoryColumnAccessor =
    | 'scripture_category_name'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type ScriptureCategorySortDirection = 'asc' | 'desc';

export interface ScriptureCategoryFilters {
    search: string | null;
    sortBy: ScriptureCategorySortBy;
    sortDir: ScriptureCategorySortDirection;
    perPage: number;
    page: number;
}

export interface ParentCategoryOption {
    id: number;
    parent_id: number | null;
    scripture_category_name: string;
    is_active: boolean;
    level: number;
    can_be_parent: boolean;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel::toArray()
 */
export interface ScriptureCategory {
    id: number;
    parent_id: number | null;
    parent_name: string | null;
    scripture_category_name: string;
    slug: string | null;
    description: string | null;
    display_order: number;
    version: number;
    is_active: boolean;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface RelatedItemSummary {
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

export interface ScriptureCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: ScriptureCategory;
    parentCategories: ParentCategoryOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

/**
 * Matches App\Modules\Admin\Presentation\Http\Requests\TempleScriptureCategory\TempleScriptureCategoryRequest
 */
export interface CategoryFormData {
    parent_id: string;
    scripture_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
