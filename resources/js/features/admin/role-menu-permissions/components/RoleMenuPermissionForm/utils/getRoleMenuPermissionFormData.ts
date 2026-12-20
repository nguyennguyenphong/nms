import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';

export function getRoleMenuPermissionFormData(
    item?: RoleMenuPermissionItem,
): RoleMenuPermissionFormValues {
    return {
        role_id: item?.role_id ?? '',
        menu_id: item?.menu_id ?? '',
        can_view: item ? Boolean(item.can_view) : true,
        is_active: item ? Boolean(item.is_active) : true,
    };
}
