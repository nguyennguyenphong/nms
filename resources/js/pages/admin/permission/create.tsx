import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { SelectOption } from '@/features/admin/permission/types';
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
    resources: SelectOption[];
    actions: SelectOption[];
    existingActionsByResource: Record<string, string[]>;
    urls: {
        list: string;
        store: string;
    };
}

export default function PermissionCreate({
    resources,
    actions,
    existingActionsByResource,
    urls,
}: PermissionCreateProps) {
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
                    <PermissionForm
                        resources={resources}
                        actions={actions}
                        existingActionsByResource={existingActionsByResource}
                        actionUrl={urls.store}
                        cancelUrl={urls.list}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
