import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleForm = lazy(
    () => import('@/features/admin/role/components/RoleForm/RoleForm'),
);

export interface RoleCreateProps {
    urls: {
        list: string;
        store: string;
    };
}

export default function CreatePage({ urls }: RoleCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.roleCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleCreateTitle')}
                    description={t('pageHeader.roleCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.roles'),
                            href: urls.list,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={320}>
                    <RoleForm actionUrl={urls.store} cancelUrl={urls.list} />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
