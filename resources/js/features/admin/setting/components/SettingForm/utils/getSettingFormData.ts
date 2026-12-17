import type { SettingFormData } from '@/features/admin/setting/components/SettingForm/types';
import type { SettingItem } from '@/features/admin/setting/types';

export function getSettingFormData(item?: SettingItem | null): SettingFormData {
    return {
        key_name: item?.key_name ?? '',
        group_name: item?.group_name ?? 'general',
        type: item?.type ?? 'text',
        options: Array.isArray(item?.options) ? item.options : [],
        value: item?.is_encrypted ? '' : (item?.value ?? ''),
        description: item?.description ?? '',
        is_encrypted: item?.is_encrypted ?? false,
    };
}
