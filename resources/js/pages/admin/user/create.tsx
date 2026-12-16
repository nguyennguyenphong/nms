import { Stack } from '@mantine/core';

import UserForm from '@/features/admin/user/components/UserForm/UserForm';
import type { UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface UserCreateProps {
    urls: UserUrls & { store: string };
}

export default function UserCreate({ urls }: UserCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.userCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.userCreateTitle')}
                    description={t('pageHeader.userCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createUser') },
                    ]}
                />

                <UserForm actionUrl={urls.store} cancelUrl={urls.index} />
            </Stack>
        </AdminLayout>
    );
}
