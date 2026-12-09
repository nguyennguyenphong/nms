export type NotificationCategorySortBy =
    | 'notificationCategoryName'
    | 'parentId'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type NotificationCategoryColumnAccessor =
    | 'notification_category_name'
    | 'parent_id'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type NotificationCategorySortDirection = 'asc' | 'desc';

export interface NotificationCategoryFilters {
    search: string | null;
    sortBy: NotificationCategorySortBy;
    sortDir: NotificationCategorySortDirection;
    perPage: number;
    page: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory\TempleNotificationCategoryViewModel::toArray()
 */
export interface NotificationCategory {
    id: number;
    parent_id: number | null;
    parent_name: string | null;
    slug: string | null;
    notification_category_name: string;
    description: string | null;
    is_active: boolean;
    display_order: number;
    depth_level: number;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface RelatedSummaryItem {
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

export interface NotificationCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: NotificationCategory;
    parentCategories: NotificationCategory[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

/**
 * Matches App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCategory\TempleNotificationCategoryRequest
 */
export interface CategoryFormData {
    notification_category_name: string;
    parent_id: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
