import { buildDharmaVoiceActionUrls } from '@/features/admin/dharma-voice/constants';
import type {
    DharmaVoice,
    DharmaVoiceUrls,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface DharmaVoiceDeleteProps {
    item: DharmaVoice;
    urls: DharmaVoiceUrls & { delete: string };
}

export default function DeletePage({ item, urls }: DharmaVoiceDeleteProps) {
    const { t } = useTranslation();
    const { detailUrl } = buildDharmaVoiceActionUrls(urls.index, item.id);
    const title = t('pageHeader.dharmaVoiceDeleteTitle', {
        name: item.title,
    });
    const description = t('pageHeader.dharmaVoiceDeleteDescription', {
        name: item.title,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.dharmaVoiceTitle', {
                name: item.title,
            })}
            pageTitle={title}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.dharmaVoice')}
            itemLabel={item.title}
            alertTitle={title}
            alertMessage={description}
            urls={{
                index: urls.index,
                show: detailUrl,
                delete: urls.delete,
            }}
        />
    );
}
