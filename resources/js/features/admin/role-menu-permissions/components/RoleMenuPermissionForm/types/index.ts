import type {
    RoleMenuPermissionItem,
    SelectOption,
} from '@/features/admin/role-menu-permissions/types';

export interface RoleMenuPermissionFormValues {
    role_id: string;
    menu_id: string;
    can_view: boolean;
    is_active: boolean;
}

export interface RoleMenuPermissionFormProps {
    item?: RoleMenuPermissionItem;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    protectedMenuIds?: string[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
