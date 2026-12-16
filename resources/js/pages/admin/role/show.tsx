import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { RoleItem } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleForm = lazy(
    () => import('@/features/admin/role/components/RoleForm/RoleForm'),
);

interface RoleShowProps {
    item: RoleItem;
    urls: {
        list: string;
        update: string;
        deleteConfirmation: string | null;
    };
}

export default function RoleShow({ item, urls }: RoleShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.role_name}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleDetailTitle')}
                    description={t('pageHeader.roleDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.roles'), href: urls.list },
                        { label: item.role_name },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <RoleForm
                        item={item}
                        actionUrl={urls.update}
                        cancelUrl={urls.list}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
