export type TempleScriptureSortBy =
    | 'title'
    | 'slug'
    | 'author'
    | 'download_count'
    | 'view_count'
    | 'is_featured'
    | 'is_public'
    | 'created_at'
    | 'updated_at';

export type TempleScriptureSortDirection = 'asc' | 'desc';

export interface TempleScriptureFilters {
    search: string | null;
    sort_by: TempleScriptureSortBy;
    sort_dir: TempleScriptureSortDirection;
    per_page: number;
}

export interface ScriptureCategoryOption {
    id: number;
    parent_id: number | null;
    scripture_category_name: string;
    is_active: boolean;
    level: number;
}

export interface TempleScriptureStats {
    total: number;
    active: number;
    hidden: number;
    deleted: number;
    totalDownloads: number;
    totalViews: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\TempleScripture\TempleScriptureViewModel::toArray()
 */
export interface TempleScripture {
    id: number;
    category_id: number;
    category_name: string | null;
    category_url: string | null;
    title: string;
    slug: string;
    author: string | null;
    translator: string | null;
    summary: string;
    content: string | null;
    pdf_url: string | null;
    pdf_file_size: number | null;
    pdf_page_count: number | null;
    epub_url: string | null;
    cover_image: string | null;
    download_count: number;
    view_count: number;
    is_featured: boolean;
    is_public: boolean;
    is_downloaded: boolean;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    created_at_formatted: string | null;
    updated_at_formatted: string | null;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string | null;
    delete_url: string | null;
    delete_confirmation_url: string | null;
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

export interface TempleScriptureUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface ScriptureFormData {
    category_id: string;
    title: string;
    slug: string;
    author: string;
    translator: string;
    summary: string;
    content: string;
    cover_image: File | string | null;
    pdf_url: File | string | null;
    epub_url: File | string | null;
    is_featured: boolean;
    is_public: boolean;
    is_downloaded: boolean;
    remove_cover_image: boolean;
    remove_pdf_url: boolean;
    remove_epub_url: boolean;
    version?: number;
}

export interface ScriptureFormProps {
    item?: TempleScripture;
    categories: ScriptureCategoryOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
