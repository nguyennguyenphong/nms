import { lazy } from 'react';

import type { DharmaVoiceCategoryUrls } from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryCreateProps {
    urls: DharmaVoiceCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/dharma-voice-category/components/CategoryForm'
        ),
);

export default function CreatePage({ urls }: DharmaVoiceCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createDharmaVoiceCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryCreateTitle')}
                    description={t(
                        'pageHeader.dharmaVoiceCategoryCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.dharmaVoiceCategories',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createDharmaVoiceCategory',
                            ),
                        },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm indexUrl={urls.index} actionUrl={urls.store} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
