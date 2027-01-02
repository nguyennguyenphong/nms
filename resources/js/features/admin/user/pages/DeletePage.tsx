import type { UserItem, UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface UserDeleteProps {
    item: UserItem;
    urls: UserUrls & { detail: string; delete: string };
}

export default function DeletePage({ item, urls }: UserDeleteProps) {
    const { t } = useTranslation();
    const deleteDescription = t('pageHeader.userDeleteDescription', {
        name: item.username,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.userDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.users')}
            itemLabel={item.username}
            itemDescription={item.email}
            alertMessage={deleteDescription}
            urls={{
                index: urls.index,
                show: urls.detail,
                delete: urls.delete,
            }}
        />
    );
}
