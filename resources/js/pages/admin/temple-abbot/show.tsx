import { Stack } from '@mantine/core';

import AbbotForm from '@/features/admin/temple-abbot/components/AbbotForm/AbbotForm';
import type {
    SelectOption,
    TempleAbbotItem,
    TempleAbbotUrls,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleAbbotShowProps {
    item: TempleAbbotItem;
    monastics: SelectOption[];
    urls: TempleAbbotUrls & {
        update: string;
        deleteConfirmation: string;
        exportPdf: string;
    };
}

export default function TempleAbbotShow({ item, monastics, urls }: TempleAbbotShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.dharma_name}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeAbbotDetailTitle')}
                    description={t('pageHeader.templeAbbotDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAbbots'), href: urls.index },
                        { label: item.dharma_name },
                    ]}
                />

                <AbbotForm
                    item={item}
                    monastics={monastics}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                    exportPdfUrl={urls.exportPdf}
                    searchMonasticsUrl={urls.searchMonastics}
                />
            </Stack>
        </AdminLayout>
    );
}
