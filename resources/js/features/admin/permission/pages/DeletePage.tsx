import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface PermissionDeleteProps {
    item: PermissionItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({ item, urls }: PermissionDeleteProps) {
    const { t } = useTranslation();
    const deleteDescription = t('pageHeader.permissionDeleteDescription', {
        name: item.permission_name,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.permissionDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.permissions')}
            itemLabel={item.permission_name}
            itemDescription={`${item.resource}.${item.action}`}
            alertMessage={deleteDescription}
            urls={{
                index: urls.list,
                show: urls.show,
                delete: urls.delete,
            }}
        />
    );
}
