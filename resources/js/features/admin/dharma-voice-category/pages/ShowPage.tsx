import { lazy } from 'react';

import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryUrls,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryShowProps {
    item: DharmaVoiceCategory;
    urls: DharmaVoiceCategoryUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/dharma-voice-category/components/CategoryForm'
        ),
);

export default function ShowPage({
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryTitle', {
                        name: item.dharma_category_name,
                    })}
                    description={t('pageHeader.dharmaVoiceCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.dharmaVoiceCategories',
                            ),
                            href: urls.index,
                        },
                        { label: item.dharma_category_name },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm
                        item={item}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
