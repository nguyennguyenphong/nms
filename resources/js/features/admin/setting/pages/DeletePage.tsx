import type { SettingItem } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface SettingDeleteProps {
    item: SettingItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({ item, urls }: SettingDeleteProps) {
    const { t } = useTranslation();
    const deleteDescription = t('pageHeader.settingDeleteDescription', {
        name: item.key_name,
    });

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.settingDeleteTitle')}
            pageDescription={deleteDescription}
            moduleLabel={t('pageHeader.breadcrumbs.settings')}
            itemLabel={item.key_name}
            itemDescription={item.description || item.group_name}
            alertMessage={deleteDescription}
            confirmTitle={t('pageHeader.settingDeleteTitle')}
            confirmMessage={deleteDescription}
            urls={urls}
        />
    );
}
