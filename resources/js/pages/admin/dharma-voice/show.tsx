import { Stack } from '@mantine/core';

import { DharmaVoiceForm } from '@/features/admin/dharma-voice/components';
import type {
    DharmaVoice,
    DharmaVoiceCategoryOption,
    DharmaVoiceUrls,
    SelectOption,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceShowProps {
    item: DharmaVoice;
    categories: DharmaVoiceCategoryOption[];
    monastics: SelectOption[];
    mediaTypes: SelectOption[];
    statuses: SelectOption[];
    urls: DharmaVoiceUrls & { update: string; deleteConfirmation: string };
}

export default function DharmaVoiceShow({
    item,
    categories,
    monastics,
    mediaTypes,
    statuses,
    urls,
}: DharmaVoiceShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showDharmaVoiceTitle', {
                name: item.title,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceTitle', {
                        name: item.title,
                    })}
                    description={t('pageHeader.dharmaVoiceDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoice'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />
                <DharmaVoiceForm
                    item={item}
                    categories={categories}
                    monastics={monastics}
                    mediaTypes={mediaTypes}
                    statuses={statuses}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
