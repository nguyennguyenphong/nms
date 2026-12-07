import type {
    EventTypeOption,
    EventStatusOption,
    TempleEvent,
    TempleEventCategoryOption,
    TempleContact,
    TempleTagOption,
} from '@/features/admin/temple-event/types';

import type { InertiaFormProps } from '@inertiajs/react';

export type TempleEventFormChange = InertiaFormProps<TempleEventFormData>['setData'];

export interface TempleEventFormProps {
    item?: TempleEvent;
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    availableTags?: TempleTagOption[];
    defaultContact?: TempleContact;
    contactRequired?: boolean;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export interface TempleEventFormData {
    event_category_id: string;
    title: string;
    slug: string;
    event_type: string;
    description: string;
    content: string;
    start_date: string;
    end_date: string;
    location: string;
    map_latitude: number;
    map_longitude: number;
    contact_person: string;
    contact_phone: string;
    contact_email: string;
    status: string;
    max_participants: number;
    requires_registration: boolean;
    requires_approval: boolean;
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
