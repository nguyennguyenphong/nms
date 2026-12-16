import type { RoleUserFormData } from '@/features/admin/role-user/components/RoleUserForm/types';
import type { RoleUserItem } from '@/features/admin/role-user/types';

export function getRoleUserFormData(item?: RoleUserItem | null): RoleUserFormData {
    return {
        user_id: item?.user_id ? String(item.user_id) : '',
        role_id: item?.role_id ? String(item.role_id) : '',
        is_active: item?.is_active ?? true,
    };
}
