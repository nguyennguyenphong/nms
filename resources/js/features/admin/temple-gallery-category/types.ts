export type GalleryCategorySortBy =
    | 'galleryCategoryName'
    | 'parentId'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type GalleryCategoryColumnAccessor =
    | 'gallery_category_name'
    | 'parent_id'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type GalleryCategorySortDirection = 'asc' | 'desc';

export interface GalleryCategoryFilters {
    search: string | null;
    sortBy: GalleryCategorySortBy;
    sortDir: GalleryCategorySortDirection;
    perPage: number;
    page: number;
}

export interface GalleryCategory {
    id: number;
    parent_id: number | null;
    parent_name: string | null;
    slug: string;
    gallery_category_name: string;
    description: string | null;
    cover_image: string | null;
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

export interface GalleryCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: GalleryCategory;
    parentCategories: GalleryCategory[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export interface CategoryFormData {
    parent_id: string;
    gallery_category_name: string;
    slug: string;
    description: string;
    cover_image: File | string | null;
    remove_cover_image: boolean;
    is_active: boolean;
    display_order: string;
    version?: number;
}
