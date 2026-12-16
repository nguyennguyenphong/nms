import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionForm = lazy(
    () =>
        import(
            '@/features/admin/permission/components/PermissionForm/PermissionForm'
        ),
);

interface PermissionCreateProps {
    urls: {
        list: string;
        store: string;
    };
}

export default function PermissionCreate({ urls }: PermissionCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.permissionCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionCreateTitle')}
                    description={t('pageHeader.permissionCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissions'),
                            href: urls.list,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <PermissionForm actionUrl={urls.store} cancelUrl={urls.list} />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
