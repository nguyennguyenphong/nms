import type {
    SelectOption,
    TempleNews,
    TempleNewsCategoryOption,
} from '@/features/admin/temple-news/types';

export interface TempleNewsFormData {
    category_id: string;
    title: string;
    slug: string;
    summary: string;
    content: string;
    video_url: string;
    priority_level: string;
    status: string;
    published_at: string;
    sort_order: string;
    is_public: boolean;
    is_featured: boolean;
    is_breaking: boolean;
    is_repeated: boolean;
    allow_comment: boolean;
    allow_share: boolean;
    allow_download: boolean;
    allow_print: boolean;
    thumbnail: File | string | null;
    banner: File | string | null;
    remove_thumbnail: boolean;
    remove_banner: boolean;
    meta_title: string;
    meta_slug: string;
    meta_description: string;
    meta_keywords: string[];
    canonical_url: string;
    version?: number;
}

export type TempleNewsFormChange = <K extends keyof TempleNewsFormData>(
    key: K,
    value: TempleNewsFormData[K],
) => void;

export interface TempleNewsFormProps {
    item?: TempleNews;
    categories: TempleNewsCategoryOption[];
    newsStatuses: SelectOption[];
    newsPriorities: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
