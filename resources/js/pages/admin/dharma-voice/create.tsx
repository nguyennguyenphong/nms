import { Stack } from '@mantine/core';

import { DharmaVoiceForm } from '@/features/admin/dharma-voice/components';
import type {
    DharmaVoiceCategoryOption,
    DharmaVoiceUrls,
    SelectOption,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCreateProps {
    categories: DharmaVoiceCategoryOption[];
    monastics: SelectOption[];
    mediaTypes: SelectOption[];
    statuses: SelectOption[];
    urls: DharmaVoiceUrls & { store: string };
}

export default function DharmaVoiceCreate({
    categories,
    monastics,
    mediaTypes,
    statuses,
    urls,
}: DharmaVoiceCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.dharmaVoicesCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCreateTitle')}
                    description={t('pageHeader.dharmaVoiceCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoice'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createDharmaVoice') },
                    ]}
                />
                <DharmaVoiceForm
                    categories={categories}
                    monastics={monastics}
                    mediaTypes={mediaTypes}
                    statuses={statuses}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
