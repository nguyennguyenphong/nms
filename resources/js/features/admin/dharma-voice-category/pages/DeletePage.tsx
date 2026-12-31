import { List } from '@mantine/core';

import { buildCategoryActionUrls } from '@/features/admin/dharma-voice-category/constants';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryUrls,
    RelatedVoiceSummary,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface DharmaVoiceCategoryDeleteProps {
    item: DharmaVoiceCategory;
    voices: RelatedVoiceSummary[];
    urls: DharmaVoiceCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    voices,
    urls,
}: DharmaVoiceCategoryDeleteProps) {
    const { t } = useTranslation();
    const { detailUrl } = buildCategoryActionUrls(urls.index, item.id);
    const title = t('pageHeader.dharmaVoiceCategoryDeleteTitle', {
        name: item.dharma_category_name,
    });
    const description = t('pageHeader.dharmaVoiceCategoryDeleteDescription', {
        name: item.dharma_category_name,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.dharmaVoiceCategoryTitle', {
                name: item.dharma_category_name,
            })}
            pageTitle={title}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.dharmaVoiceCategories')}
            itemLabel={item.dharma_category_name}
            alertTitle={title}
            alertMessage={description}
            details={
                <div>
                    <AppText fw={600} mb="xs">
                        {t(
                            'dharmaVoiceCategory.dharmaVoiceCategoryDeleteVoices',
                            {
                                name: item.dharma_category_name,
                            },
                        )}{' '}
                        ({voices.length})
                    </AppText>
                    {voices.length > 0 ? (
                        <List withPadding>
                            {voices.map((voice) => (
                                <List.Item key={voice.id}>
                                    {voice.title}
                                </List.Item>
                            ))}
                        </List>
                    ) : (
                        <AppText size="sm" c="dimmed">
                            {t(
                                'dharmaVoiceCategory.dharmaVoiceCategoryDeleteEmpty',
                                {
                                    name: item.dharma_category_name,
                                },
                            )}
                        </AppText>
                    )}
                </div>
            }
            urls={{
                index: urls.index,
                show: detailUrl,
                delete: urls.delete,
            }}
        />
    );
}
