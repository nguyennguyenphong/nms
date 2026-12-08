import { Stack } from '@mantine/core';

import { CategoryForm } from '@/features/admin/dharma-voice-category/components';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryUrls,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryShowProps {
    item: DharmaVoiceCategory;
    urls: DharmaVoiceCategoryUrls & { update: string; deleteConfirmation: string };
}

export default function DharmaVoiceCategoryShow({
    item,
    urls,
}: DharmaVoiceCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showDharmaVoiceCategoryTitle', {
                name: item.dharma_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryTitle', {
                        name: item.dharma_category_name,
                    })}
                    description={t('pageHeader.dharmaVoiceCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoiceCategories'),
                            href: urls.index,
                        },
                        { label: item.dharma_category_name },
                    ]}
                />
                <CategoryForm
                    item={item}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
