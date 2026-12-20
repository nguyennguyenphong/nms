import type { RoleMenuPermissionDeleteProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function RoleMenuPermissionDelete({
    item,
    urls,
}: RoleMenuPermissionDeleteProps) {
    const { t } = useTranslation();
    const label = `${item.role_name ?? item.role_id} — ${item.menu_title ?? item.menu_id}`;

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.roleMenuPermissionsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.roleMenuPermissions')}
            itemLabel={label}
            urls={urls}
        />
    );
}
