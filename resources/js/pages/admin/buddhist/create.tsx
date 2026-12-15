import { Stack } from '@mantine/core';

import BuddhistForm from '@/features/admin/buddhist/components/BuddhistForm/BuddhistForm';
import type { BuddhistUrls, SelectOption } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface BuddhistCreateProps {
    users: SelectOption[];
    genders: SelectOption[];
    urls: BuddhistUrls & { store: string };
}

export default function BuddhistCreate({
    users,
    genders,
    urls,
}: BuddhistCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.buddhistCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.buddhistCreateTitle')}
                    description={t('pageHeader.buddhistCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.buddhists'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createBuddhist') },
                    ]}
                />

                <BuddhistForm
                    users={users}
                    genders={genders}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    searchUsersUrl={urls.searchUsers}
                />
            </Stack>
        </AdminLayout>
    );
}
