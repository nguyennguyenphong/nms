import { Stack } from '@mantine/core';

import { CategoryForm } from '@/features/admin/dharma-voice-category/components';
import type { DharmaVoiceCategoryUrls } from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryCreateProps {
    urls: DharmaVoiceCategoryUrls & { store: string };
}

export default function DharmaVoiceCategoryCreate({
    urls,
}: DharmaVoiceCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createDharmaVoiceCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryCreateTitle')}
                    description={t('pageHeader.dharmaVoiceCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoiceCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createDharmaVoiceCategory') },
                    ]}
                />
                <CategoryForm
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
