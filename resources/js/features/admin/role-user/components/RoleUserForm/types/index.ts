import type { RoleUserItem, SelectOption } from '@/features/admin/role-user/types';

export interface RoleUserFormData {
    user_id: string;
    role_id: string;
    is_active: boolean;
}

export type RoleUserFormChange = <K extends keyof RoleUserFormData>(
    field: K,
    value: RoleUserFormData[K],
) => void;

export interface RoleUserFormProps {
    item?: RoleUserItem | null;
    users: SelectOption[];
    roles: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    searchUsersUrl?: string;
}
