import type { PermissionRoleItem } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface PermissionRoleDeleteProps {
    item: PermissionRoleItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({
    item,
    urls,
}: PermissionRoleDeleteProps) {
    const { t } = useTranslation();
    const displayLabel = `${item.role_name ?? item.role_id} - ${item.permission_name ?? item.permission_id}`;
    const deleteDescription = t('pageHeader.permissionRoleDeleteDescription', {
        name: displayLabel,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.permissionRoleDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.permissionRoles')}
            itemLabel={displayLabel}
            itemDescription={
                item.permission_resource && item.permission_action
                    ? `${item.permission_resource}.${item.permission_action}`
                    : undefined
            }
            alertMessage={deleteDescription}
            urls={{
                index: urls.list,
                show: urls.show,
                delete: urls.delete,
            }}
        />
    );
}
