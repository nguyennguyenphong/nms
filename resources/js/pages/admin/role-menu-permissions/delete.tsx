import type { RoleMenuPermissionDeleteProps } from '@/features/admin/role-menu-permissions/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function RoleMenuPermissionDelete({ item, urls }: RoleMenuPermissionDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Phân quyền Menu theo Vai trò"
            moduleLabel="Phân quyền Menu theo Vai trò"
            itemLabel={String(item.menu_title ?? '#' + item.id)}
            urls={urls}
        />
    );
}
