import { Stack } from '@mantine/core';

import TempleRuleForm from '@/features/admin/temple-rule/components/TempleRuleForm/TempleRuleForm';
import type { TempleRulePageProps } from '@/features/admin/temple-rule/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleRuleIndex({ item, urls }: TempleRulePageProps) {
    const { t } = useTranslation();
    const actionUrl = item && urls.update ? urls.update : urls.store;

    return (
        <AdminLayout title={t('layout.sidebar.templeRules')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeRuleTitle')}
                    description={t('pageHeader.templeRuleDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeRule') },
                    ]}
                />

                <TempleRuleForm item={item} actionUrl={actionUrl} />
            </Stack>
        </AdminLayout>
    );
}
