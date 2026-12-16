import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { SelectOption } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleUserForm = lazy(
    () => import('@/features/admin/role-user/components/RoleUserForm/RoleUserForm'),
);

interface RoleUserCreateProps {
    users: SelectOption[];
    roles: SelectOption[];
    urls: {
        list: string;
        store: string;
        searchUsers?: string;
    };
}

export default function RoleUserCreate({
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

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <RoleUserForm
                        users={users}
                        roles={roles}
                        actionUrl={urls.store}
                        cancelUrl={urls.list}
                        searchUsersUrl={urls.searchUsers}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
