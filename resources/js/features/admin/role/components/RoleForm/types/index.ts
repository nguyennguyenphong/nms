import type { RoleItem } from '@/features/admin/role/types';

export interface RoleFormData {
    role_name: string;
    description: string;
    is_system: boolean;
    is_active: boolean;
}

export type RoleFormChange = <K extends keyof RoleFormData>(
    field: K,
    value: RoleFormData[K],
) => void;

export interface RoleFormProps {
    item?: RoleItem | null;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}
