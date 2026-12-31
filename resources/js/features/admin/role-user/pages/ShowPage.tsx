import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type {
    RoleUserItem,
    SelectOption,
} from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleUserForm = lazy(
    () =>
        import(
            '@/features/admin/role-user/components/RoleUserForm/RoleUserForm'
        ),
);

export interface RoleUserShowProps {
    item: RoleUserItem;
    users: SelectOption[];
    roles: SelectOption[];
    urls: {
        list: string;
        update: string;
        deleteConfirmation?: string | null;
        searchUsers?: string;
    };
}

export default function ShowPage({
    item,
    users,
    roles,
    urls,
}: RoleUserShowProps) {
    const { t } = useTranslation();
    const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;

    return (
        <AdminLayout title={displayLabel}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleUserDetailTitle')}
                    description={t('pageHeader.roleUserDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.roleUsers'),
                            href: urls.list,
                        },
                        { label: displayLabel },
                    ]}
                />

                <LazySection height={320}>
                    <RoleUserForm
                        item={item}
                        users={users}
                        roles={roles}
                        actionUrl={urls.update}
                        cancelUrl={urls.list}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        searchUsersUrl={urls.searchUsers}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
