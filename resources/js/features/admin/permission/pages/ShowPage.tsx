import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type {
    PermissionItem,
    SelectOption,
} from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionForm = lazy(
    () =>
        import(
            '@/features/admin/permission/components/PermissionForm/PermissionForm'
        ),
);

export interface PermissionShowProps {
    item: PermissionItem;
    resources: SelectOption[];
    actions: SelectOption[];
    existingActionsByResource: Record<string, string[]>;
    urls: {
        list: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export default function ShowPage({
    item,
    resources,
    actions,
    existingActionsByResource,
    urls,
}: PermissionShowProps) {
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

                <LazySection height={320}>
                    <PermissionForm
                        item={item}
                        resources={resources}
                        actions={actions}
                        existingActionsByResource={existingActionsByResource}
                        actionUrl={urls.update}
                        cancelUrl={urls.list}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
