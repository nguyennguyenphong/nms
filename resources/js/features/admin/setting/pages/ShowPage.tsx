import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type {
    SelectOption,
    SettingItem,
} from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SettingForm = lazy(
    () => import('@/features/admin/setting/components/SettingForm/SettingForm'),
);

export interface SettingShowProps {
    item: SettingItem;
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation: string;
    };
}

export default function ShowPage({
    item,
    groupOptions,
    typeOptions,
    urls,
}: SettingShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.key_name}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.settingDetailTitle')}
                    description={t('pageHeader.settingDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.settings'),
                            href: urls.index,
                        },
                        { label: item.key_name },
                    ]}
                />

                <LazySection height={320}>
                    <SettingForm
                        item={item}
                        groupOptions={groupOptions}
                        typeOptions={typeOptions}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
