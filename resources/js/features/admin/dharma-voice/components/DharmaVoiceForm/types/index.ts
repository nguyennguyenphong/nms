import type {
    DharmaVoice,
    DharmaVoiceCategoryOption,
    SelectOption,
} from '@/features/admin/dharma-voice/types';

export interface DharmaVoiceFormData {
    category_id: string;
    has_account: boolean;
    monastic_id: string;
    monastic_name: string;
    title: string;
    slug: string;
    description: string;
    content: string;
    type: string;
    media_url: string;
    media_file: File | null;
    remove_media_file: boolean;
    duration: string;
    is_featured: boolean;
    status: string;
    thumbnail: File | string | null;
    remove_thumbnail: boolean;
    version?: number;
}

export interface DharmaVoiceFormProps {
    item?: DharmaVoice;
    categories: DharmaVoiceCategoryOption[];
    monastics: SelectOption[];
    mediaTypes: SelectOption[];
    statuses: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
