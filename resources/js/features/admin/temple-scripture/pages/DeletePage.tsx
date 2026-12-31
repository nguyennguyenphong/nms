import type {
    TempleScripture,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleScriptureDeleteProps {
    item: TempleScripture;
    urls: TempleScriptureUrls & { delete: string };
}

export default function TempleScriptureDeletePage({
    item,
    urls,
}: TempleScriptureDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('templeScripture.deleteTitle', { name: item.title })}
            pageDescription={t('templeScripture.deleteDescription', {
                name: item.title,
            })}
            moduleLabel={t('templeScripture.breadcrumb')}
            itemLabel={item.title}
            alertMessage={t('templeScripture.deleteDescription', {
                name: item.title,
            })}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
