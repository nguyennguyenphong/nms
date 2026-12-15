import { Stack } from '@mantine/core';

import AbbotForm from '@/features/admin/temple-abbot/components/AbbotForm/AbbotForm';
import type { SelectOption, TempleAbbotUrls } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleAbbotCreateProps {
    monastics: SelectOption[];
    urls: TempleAbbotUrls & { store: string };
}

export default function TempleAbbotCreate({ monastics, urls }: TempleAbbotCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeAbbotCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeAbbotCreateTitle')}
                    description={t('pageHeader.templeAbbotCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAbbots'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createTempleAbbot') },
                    ]}
                />

                <AbbotForm
                    item={null}
                    monastics={monastics}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                    searchMonasticsUrl={urls.searchMonastics}
                />
            </Stack>
        </AdminLayout>
    );
}
