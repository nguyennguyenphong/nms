import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { SelectOption } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SettingForm = lazy(
    () => import('@/features/admin/setting/components/SettingForm/SettingForm'),
);

interface SettingCreateProps {
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export default function SettingCreate({
    groupOptions,
    typeOptions,
    urls,
}: SettingCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.settingCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.settingCreateTitle')}
                    description={t('pageHeader.settingCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.settings'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <SettingForm
                        groupOptions={groupOptions}
                        typeOptions={typeOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
