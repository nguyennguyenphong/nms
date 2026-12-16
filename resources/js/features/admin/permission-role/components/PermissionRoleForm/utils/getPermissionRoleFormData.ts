import type { PermissionRoleFormData } from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import type { PermissionRoleItem } from '@/features/admin/permission-role/types';

export function getPermissionRoleFormData(
    item?: PermissionRoleItem | null,
): PermissionRoleFormData {
    return {
        role_id: item?.role_id ? String(item.role_id) : '',
        permission_id: item?.permission_id ? String(item.permission_id) : '',
        is_active: item?.is_active ?? true,
    };
}
