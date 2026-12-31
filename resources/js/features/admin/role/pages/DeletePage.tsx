import type { RoleItem } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface RoleDeleteProps {
    item: RoleItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({ item, urls }: RoleDeleteProps) {
    const { t } = useTranslation();
    const deleteDescription = t('pageHeader.roleDeleteDescription', {
        name: item.role_name,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.roleDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.roles')}
            itemLabel={item.role_name}
            itemDescription={item.description}
            alertMessage={deleteDescription}
            urls={{
                index: urls.list,
                show: urls.show,
                delete: urls.delete,
            }}
        />
    );
}
