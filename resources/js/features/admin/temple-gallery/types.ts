export type TempleGallerySortBy =
    | 'title'
    | 'slug'
    | 'status'
    | 'eventDate'
    | 'displayOrder'
    | 'viewCount'
    | 'createdAt'
    | 'updatedAt';

export type TempleGalleryColumnAccessor =
    | 'title'
    | 'slug'
    | 'status'
    | 'event_date'
    | 'display_order'
    | 'view_count'
    | 'created_at'
    | 'updated_at';

export type TempleGallerySortDirection = 'asc' | 'desc';

export interface PublicationStatusOption {
    value: string;
    label: string;
}

export interface GalleryMediaItem {
    id: number;
    file_path: string;
    url: string;
    title: string | null;
    file_size: number;
    display_order: number;
}

export interface TempleGalleryCategoryOption {
    id: number;
    parent_id: number | null;
    parent_name: string | null;
    gallery_category_name: string;
    depth_level: number;
    is_active: boolean;
}

export interface TempleGallery {
    id: number;
    gallery_category_id: number;
    category_name: string | null;
    category_url: string | null;
    title: string;
    slug: string;
    description: string | null;
    content: string | null;
    thumbnail: string | null;
    banner: string | null;
    event_date: string | null;
    event_date_formatted: string | null;
    location: string | null;
    photographer: string | null;
    status: string;
    is_featured: boolean;
    display_order: number;
    view_count: number;
    like_count: number;
    share_count: number;
    version: number;
    created_name: string | null;
    updated_name: string | null;
    created_at_formatted: string;
    updated_at_formatted: string;
    photos: GalleryMediaItem[];
    videos: GalleryMediaItem[];
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export interface TempleGalleryFilters {
    search: string | null;
    categoryId: string | null;
    status: string | null;
    sortBy: TempleGallerySortBy;
    sortDir: TempleGallerySortDirection;
    perPage: number;
    page: number;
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

export interface TempleGalleryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface TempleGalleryFormData {
    gallery_category_id: string;
    title: string;
    slug: string;
    description: string;
    content: string;
    event_date: string;
    location: string;
    photographer: string;
    status: string;
    is_featured: boolean;
    display_order: string;
    thumbnail: File | string | null;
    banner: File | string | null;
    remove_thumbnail: boolean;
    remove_banner: boolean;
    photos: File[];
    videos: File[];
    removed_item_ids: number[];
    version?: number;
}

export interface TempleGalleryFormProps {
    item?: TempleGallery;
    categories: TempleGalleryCategoryOption[];
    publicationStatuses: PublicationStatusOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
