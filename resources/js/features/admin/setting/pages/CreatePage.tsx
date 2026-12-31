import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type { SelectOption } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SettingForm = lazy(
    () => import('@/features/admin/setting/components/SettingForm/SettingForm'),
);

export interface SettingCreateProps {
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export default function CreatePage({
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

                <LazySection height={320}>
                    <SettingForm
                        groupOptions={groupOptions}
                        typeOptions={typeOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
