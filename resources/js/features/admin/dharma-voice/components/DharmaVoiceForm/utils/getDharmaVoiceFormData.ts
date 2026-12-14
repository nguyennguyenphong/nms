import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import type { DharmaVoice } from '@/features/admin/dharma-voice/types';

export function getDharmaVoiceFormData(item?: DharmaVoice): DharmaVoiceFormData {
    const hasAccount = item ? Boolean(item.monastic_id) : true;

    return {
        category_id: item ? String(item.category_id) : '',
        has_account: hasAccount,
        monastic_id: item?.monastic_id ? String(item.monastic_id) : '',
        monastic_name: !hasAccount && item?.monastic_name ? item.monastic_name : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        type: item?.type ?? 'video',
        media_url: item?.media_url ?? '',
        media_file: null,
        remove_media_file: false,
        duration: item?.duration !== null && item?.duration !== undefined ? String(item.duration) : '',
        is_featured: item?.is_featured ?? false,
        status: item?.status ?? 'published',
        thumbnail: item?.thumbnail ?? null,
        remove_thumbnail: false,
        version: item?.version,
    };
}
