import type { RoleFormData } from '@/features/admin/role/components/RoleForm/types';
import type { RoleItem } from '@/features/admin/role/types';

export function getRoleFormData(item?: RoleItem | null): RoleFormData {
    return {
        role_name: item?.role_name ?? '',
        description: item?.description ?? '',
        is_system: item?.is_system ?? false,
        is_active: item?.is_active ?? true,
    };
}
