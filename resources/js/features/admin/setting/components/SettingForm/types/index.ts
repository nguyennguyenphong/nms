import type { SelectOption, SettingItem } from '@/features/admin/setting/types';

export interface SettingFormData {
    key_name: string;
    group_name: string;
    type: string;
    options: SelectOption[];
    value: string;
    description: string;
    is_encrypted: boolean;
}

export type SettingFormChange = <K extends keyof SettingFormData>(
    field: K,
    value: SettingFormData[K],
) => void;

export interface SettingFormProps {
    item?: SettingItem | null;
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}
