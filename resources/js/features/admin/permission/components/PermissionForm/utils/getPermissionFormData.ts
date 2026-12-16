import type { PermissionFormData } from '@/features/admin/permission/components/PermissionForm/types';
import type { PermissionItem } from '@/features/admin/permission/types';

export function getPermissionFormData(
    item?: PermissionItem | null,
): PermissionFormData {
    return {
        permission_name: item?.permission_name ?? '',
        resource: item?.resource ?? '',
        action: item?.action ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
    };
}
