import { Stack } from '@mantine/core';

import TempleInfoForm from '@/features/admin/temple-info/components/TempleInfoForm/TempleInfoForm';
import type { TempleInfoPageProps } from '@/features/admin/temple-info/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleInfoIndex({ item, urls }: TempleInfoPageProps) {
    const { t } = useTranslation();
    const actionUrl = item && urls.update ? urls.update : urls.store;

    return (
        <AdminLayout title={t('layout.sidebar.templeInformation')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeInfoTitle')}
                    description={t('pageHeader.templeInfoDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeInfo') },
                    ]}
                />

                <TempleInfoForm item={item} actionUrl={actionUrl} />
            </Stack>
        </AdminLayout>
    );
}
