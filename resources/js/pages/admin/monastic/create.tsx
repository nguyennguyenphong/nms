import { Stack } from '@mantine/core';

import MonasticForm from '@/features/admin/monastic/components/MonasticForm/MonasticForm';
import type { MonasticUrls, SelectOption } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface MonasticCreateProps {
    users: SelectOption[];
    genders: SelectOption[];
    urls: MonasticUrls & { store: string };
}

export default function MonasticCreate({
    users,
    genders,
    urls,
}: MonasticCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.monasticCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.monasticCreateTitle')}
                    description={t('pageHeader.monasticCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.monastics'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createMonastic') },
                    ]}
                />

                <MonasticForm
                    item={null}
                    users={users}
                    genders={genders}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                    searchUsersUrl={urls.searchUsers}
                />
            </Stack>
        </AdminLayout>
    );
}
