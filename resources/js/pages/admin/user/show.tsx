import { Stack } from '@mantine/core';

import UserForm from '@/features/admin/user/components/UserForm/UserForm';
import type { UserItem, UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface UserShowProps {
    item: UserItem;
    urls: UserUrls & { update: string };
}

export default function UserShow({ item, urls }: UserShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.userDetailTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.userDetailTitle')}
                    description={t('pageHeader.userDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: item.username },
                    ]}
                />

                <UserForm
                    item={item}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    lockUrl={urls.lock}
                    resetPasswordUrl={urls.resetPassword}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
