import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionForm = lazy(
    () =>
        import(
            '@/features/admin/permission/components/PermissionForm/PermissionForm'
        ),
);

interface PermissionShowProps {
    item: PermissionItem;
    urls: {
        list: string;
        update: string;
        deleteConfirmation: string;
    };
}

export default function PermissionShow({ item, urls }: PermissionShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.permission_name}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionDetailTitle')}
                    description={t('pageHeader.permissionDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissions'),
                            href: urls.list,
                        },
                        { label: item.permission_name },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <PermissionForm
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
