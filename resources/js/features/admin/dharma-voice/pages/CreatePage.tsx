import { lazy } from 'react';

import type {
    DharmaVoiceCategoryOption,
    DharmaVoiceUrls,
    SelectOption,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCreateProps {
    categories: DharmaVoiceCategoryOption[];
    monastics: SelectOption[];
    mediaTypes: SelectOption[];
    statuses: SelectOption[];
    urls: DharmaVoiceUrls & { store: string };
}

const DharmaVoiceForm = lazy(
    () =>
        import(
            '@/features/admin/dharma-voice/components/DharmaVoiceForm/DharmaVoiceForm'
        ),
);

export default function CreatePage({
    categories,
    monastics,
    mediaTypes,
    statuses,
    urls,
}: DharmaVoiceCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.dharmaVoicesCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCreateTitle')}
                    description={t('pageHeader.dharmaVoiceCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoice'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createDharmaVoice',
                            ),
                        },
                    ]}
                />
                <LazySection height={360}>
                    <DharmaVoiceForm
                        categories={categories}
                        monastics={monastics}
                        mediaTypes={mediaTypes}
                        statuses={statuses}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
