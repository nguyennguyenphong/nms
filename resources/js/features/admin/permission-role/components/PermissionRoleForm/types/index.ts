import type {
    PermissionRoleItem,
    SelectOption,
} from '@/features/admin/permission-role/types';

export interface PermissionRoleFormData {
    role_id: string;
    permission_id: string;
    is_active: boolean;
}

export type PermissionRoleFormChange = <K extends keyof PermissionRoleFormData>(
    field: K,
    value: PermissionRoleFormData[K],
) => void;

export interface PermissionRoleFormProps {
    item?: PermissionRoleItem | null;
    roles: SelectOption[];
    permissions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    searchPermissionsUrl?: string;
}
