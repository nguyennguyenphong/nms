import type { PermissionItem, SelectOption } from '@/features/admin/permission/types';

export interface PermissionFormData {
    permission_name: string;
    resource: string;
    action: string;
    description: string;
    is_active: boolean;
}

export type PermissionFormChange = <K extends keyof PermissionFormData>(
    field: K,
    value: PermissionFormData[K],
) => void;

export interface PermissionFormProps {
    item?: PermissionItem | null;
    resources: SelectOption[];
    actions: SelectOption[];
    existingActionsByResource?: Record<string, string[]>;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}
