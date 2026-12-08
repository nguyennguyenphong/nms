export type DharmaVoiceCategorySortBy =
    | 'dharmaCategoryName'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type DharmaVoiceCategoryColumnAccessor =
    | 'dharma_category_name'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type DharmaVoiceCategorySortDirection = 'asc' | 'desc';

export interface DharmaVoiceCategoryFilters {
    search: string | null;
    sortBy: DharmaVoiceCategorySortBy;
    sortDir: DharmaVoiceCategorySortDirection;
    perPage: number;
    page: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel::toArray()
 */
export interface DharmaVoiceCategory {
    id: number;
    slug: string | null;
    dharma_category_name: string;
    description: string | null;
    is_active: boolean;
    display_order: number;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface RelatedVoiceSummary {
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

export interface DharmaVoiceCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: DharmaVoiceCategory;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

/**
 * Matches App\Modules\Admin\Presentation\Http\Requests\DharmaVoiceCategory\DharmaVoiceCategoryRequest
 */
export interface CategoryFormData {
    dharma_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
