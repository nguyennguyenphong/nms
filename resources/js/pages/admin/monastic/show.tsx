import { Stack } from '@mantine/core';

import MonasticForm from '@/features/admin/monastic/components/MonasticForm/MonasticForm';
import type {
    MonasticItem,
    MonasticUrls,
    SelectOption,
} from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface MonasticShowProps {
    item: MonasticItem;
    users: SelectOption[];
    genders: SelectOption[];
    urls: MonasticUrls & { update: string; deleteConfirmation: string };
}

export default function MonasticShow({
    item,
    users,
    genders,
    urls,
}: MonasticShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.dharma_name}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.monasticDetailTitle')}
                    description={t('pageHeader.monasticDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.monastics'), href: urls.index },
                        { label: item.dharma_name },
                    ]}
                />

                <MonasticForm
                    item={item}
                    users={users}
                    genders={genders}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                    searchUsersUrl={urls.searchUsers}
                />
            </Stack>
        </AdminLayout>
    );
}
