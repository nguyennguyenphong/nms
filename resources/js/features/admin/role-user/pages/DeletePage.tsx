import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface RoleUserDeleteProps {
    item: RoleUserItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({ item, urls }: RoleUserDeleteProps) {
    const { t } = useTranslation();
    const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;
    const deleteDescription = t('pageHeader.roleUserDeleteDescription', {
        name: displayLabel,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.roleUserDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.roleUsers')}
            itemLabel={displayLabel}
            itemDescription={item.user_email || item.role_name}
            alertMessage={deleteDescription}
            urls={{
                index: urls.list,
                show: urls.show,
                delete: urls.delete,
            }}
        />
    );
}
