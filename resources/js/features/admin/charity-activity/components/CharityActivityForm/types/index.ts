import type {
    CharityActivity,
    CharityActivityTagOption,
    SelectOption,
} from '@/features/admin/charity-activity/types';

export interface CharityActivityFormData {
    fund_id: string;
    type: string;
    title: string;
    slug: string;
    description: string;
    content: string;
    address: string;
    start_date: string;
    end_date: string;
    target_amount: number | string;
    status: string;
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
    tags: string[];
    version?: number;
}

export type CharityActivityFormChange = <K extends keyof CharityActivityFormData>(
    key: K,
    value: CharityActivityFormData[K],
) => void;

export interface CharityActivityFormProps {
    item?: CharityActivity;
    funds: SelectOption[];
    activityTypes: SelectOption[];
    activityStatuses: SelectOption[];
    availableTags?: CharityActivityTagOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
