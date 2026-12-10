import type {
    Retreat,
    RetreatFormData,
} from '@/features/admin/retreat/types';

export function getRetreatFormData(item?: Retreat): RetreatFormData {
    return {
        retreat_category_id: item ? String(item.retreat_category_id) : '',
        retreat_name: item?.retreat_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        start_time: item?.start_time ?? '',
        end_time: item?.end_time ?? '',
        max_participants: item?.max_participants ?? '',
        current_participants: item?.current_participants ?? 0,
        fee_amount: item?.fee_amount ?? 0,
        status: item?.status ?? 'draft',
        thumbnail: item?.thumbnail ?? null,
        banner: item?.banner ?? null,
        avatar: item?.avatar ?? null,
        remove_thumbnail: false,
        remove_banner: false,
        remove_avatar: false,
        version: item?.version ?? 1,
    };
}
