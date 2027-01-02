import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type { SelectOption } from '@/features/admin/role-user/types';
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

export interface RoleUserCreateProps {
    users: SelectOption[];
    roles: SelectOption[];
    urls: {
        list: string;
        store: string;
        searchUsers?: string;
    };
}

export default function CreatePage({
    users,
    roles,
    urls,
}: RoleUserCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.roleUserCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleUserCreateTitle')}
                    description={t('pageHeader.roleUserCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.roleUsers'),
                            href: urls.list,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={320}>
                    <RoleUserForm
                        users={users}
                        roles={roles}
                        actionUrl={urls.store}
                        cancelUrl={urls.list}
                        searchUsersUrl={urls.searchUsers}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
