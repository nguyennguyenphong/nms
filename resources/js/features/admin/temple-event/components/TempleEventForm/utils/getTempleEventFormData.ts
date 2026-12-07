import type { TempleContact, TempleEvent } from '@/features/admin/temple-event/types';
import type { TempleEventFormData } from '@/features/admin/temple-event/components/TempleEventForm/types';

export function getTempleEventFormData(
    item?: TempleEvent,
    defaultContact?: TempleContact,
): TempleEventFormData {
    return {
        event_category_id: item?.event_category_id
            ? String(item.event_category_id)
            : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        event_type: item?.event_type ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        start_date: item?.start_date ?? '',
        end_date: item?.end_date ?? '',
        location: item?.location ?? '',
        map_latitude: item?.map_latitude ?? 9.015078095064544,
        map_longitude: item?.map_longitude ?? 105.1891105688582,
        contact_person: item?.contact_person ?? defaultContact?.contact_person ?? '',
        contact_phone: item?.contact_phone ?? defaultContact?.contact_phone ?? '',
        contact_email: item?.contact_email ?? defaultContact?.contact_email ?? '',
        status: item?.status ?? 'published',
        max_participants: item?.max_participants ?? 0,
        requires_registration: item?.requires_registration ?? false,
        requires_approval: item?.requires_approval ?? false,
        is_public: item?.is_public ?? false,
        is_featured: item?.is_featured ?? false,
        is_breaking: item?.is_breaking ?? false,
        is_repeated: item?.is_repeated ?? false,
        allow_comment: item?.allow_comment ?? false,
        allow_share: item?.allow_share ?? false,
        allow_download: item?.allow_download ?? false,
        allow_print: item?.allow_print ?? false,
        thumbnail: item?.thumbnail ?? null,
        banner: item?.banner ?? null,
        remove_thumbnail: false,
        remove_banner: false,
        meta_title: item?.meta_title ?? '',
        meta_slug: item?.meta_slug ?? '',
        meta_description: item?.meta_description ?? '',
        meta_keywords: item?.meta_keywords ?? [],
        canonical_url: item?.canonical_url ?? '',
        tags: item?.tag_names ?? item?.tags?.map((tag) => tag.name) ?? [],
        version: item?.version,
    };
}
